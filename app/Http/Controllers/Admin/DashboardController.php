<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\GymCheckIn;
use App\Models\GymZone;
use App\Models\QueueTicket;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $members = User::query()->where('role', 'member');

        return view('admin.dashboard', [
            'totalMembers' => (clone $members)->count(),
            'activeMembers' => (clone $members)->where('membership_status', 'Aktif')->count(),
            'pendingMembers' => (clone $members)->where('membership_status', 'Pending')->count(),
            'activeCheckIns' => GymCheckIn::query()->whereNull('checked_out_at')->count(),
            'activeQueueTickets' => QueueTicket::query()
                ->whereDate('queue_date', today())
                ->whereIn('status', QueueTicket::ACTIVE_STATUSES)
                ->count(),
            'totalEquipment' => Equipment::query()->where('is_active', true)->count(),
            'zones' => GymZone::query()
                ->where('is_active', true)
                ->withCount([
                    'checkIns as occupancy_count' => fn ($query) => $query->whereNull('checked_out_at'),
                ])
                ->withCount([
                    'equipment as active_equipment_count' => fn ($query) => $query->where('is_active', true),
                ])
                ->orderBy('name')
                ->get(),
            'recentMembers' => (clone $members)->latest()->limit(5)->get(),
            'recentQueueTickets' => QueueTicket::query()
                ->with(['user:id,name,member_id', 'equipment:id,name,code'])
                ->latest('queued_at')
                ->limit(8)
                ->get(),
            'currentTime' => now(),
        ]);
    }
}
