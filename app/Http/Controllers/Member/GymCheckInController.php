<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGymCheckInRequest;
use App\Models\GymCheckIn;
use App\Models\GymZone;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GymCheckInController extends Controller
{
    public function store(StoreGymCheckInRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $user = User::query()
                ->whereKey($request->user()->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $zone = GymZone::query()
                ->whereKey($request->integer('gym_zone_id'))
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            if ($zone === null) {
                throw ValidationException::withMessages([
                    'gym_zone_id' => 'Zona yang dipilih sedang tidak tersedia.',
                ]);
            }

            if ($user->checkIns()->whereNull('checked_out_at')->exists()) {
                throw ValidationException::withMessages([
                    'gym_zone_id' => 'Anda sudah memiliki sesi check-in aktif.',
                ]);
            }

            $occupancy = GymCheckIn::query()
                ->where('gym_zone_id', $zone->getKey())
                ->whereNull('checked_out_at')
                ->count();

            if ($occupancy >= $zone->max_capacity) {
                throw ValidationException::withMessages([
                    'gym_zone_id' => 'Zona ini sudah mencapai kapasitas maksimum.',
                ]);
            }

            $user->checkIns()->create([
                'gym_zone_id' => $zone->getKey(),
                'checked_in_at' => now(),
            ]);
        });

        return redirect()->route('dashboard')->with('status', 'check-in-created');
    }

    public function destroy(Request $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $user = User::query()
                ->whereKey($request->user()->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $checkIn = $user->checkIns()
                ->whereNull('checked_out_at')
                ->lockForUpdate()
                ->firstOrFail();

            $checkIn->update(['checked_out_at' => now()]);
            $user->increment('total_sessions');
        });

        return redirect()->route('dashboard')->with('status', 'check-out-completed');
    }
}
