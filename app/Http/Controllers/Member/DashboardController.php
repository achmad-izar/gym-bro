<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\GymZone;
use App\Models\QueueTicket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $activeStatuses = QueueTicket::ACTIVE_STATUSES;

        $zones = GymZone::query()
            ->where('is_active', true)
            ->withCount([
                'checkIns as occupancy_count' => fn ($query) => $query->whereNull('checked_out_at'),
            ])
            ->withCount([
                'equipment as active_equipment_count' => fn ($query) => $query->where('is_active', true),
            ])
            ->orderBy('name')
            ->get();

        $equipment = Equipment::query()
            ->where('is_active', true)
            ->with('gymZone')
            ->withCount([
                'queueTickets as active_queue_count' => fn ($query) => $query
                    ->whereDate('queue_date', today())
                    ->whereIn('status', $activeStatuses),
            ])
            ->orderBy('name')
            ->get();

        $activeTicket = $user->queueTickets()
            ->with('equipment.gymZone')
            ->whereDate('queue_date', today())
            ->whereIn('status', $activeStatuses)
            ->oldest('queued_at')
            ->first();

        $activeCheckIn = $user->checkIns()
            ->with('gymZone')
            ->whereNull('checked_out_at')
            ->latest('checked_in_at')
            ->first();

        $membershipDaysRemaining = $user->membership_expires_at
            ? max((int) now()->startOfDay()->diffInDays($user->membership_expires_at, false), 0)
            : null;

        return view('dashboard', [
            'user' => $user,
            'zones' => $zones,
            'equipment' => $equipment,
            'activeTicket' => $activeTicket,
            'activeCheckIn' => $activeCheckIn,
            'todayTicketCount' => $user->queueTickets()->whereDate('queue_date', today())->count(),
            'membershipDaysRemaining' => $membershipDaysRemaining,
        ]);
    }
}
