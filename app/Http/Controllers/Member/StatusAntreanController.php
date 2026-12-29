<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQueueTicketRequest;
use App\Models\Equipment;
use App\Models\QueueTicket;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StatusAntreanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $activeTicket = $user->queueTickets()
            ->with('equipment.gymZone')
            ->whereDate('queue_date', today())
            ->whereIn('status', QueueTicket::ACTIVE_STATUSES)
            ->oldest('queued_at')
            ->first();

        $aheadCount = 0;
        $waitingCount = 0;
        $estimatedWaitMinutes = 0;
        $queueProgress = 0;

        if ($activeTicket !== null) {
            $queue = $activeTicket->equipment->queueTickets()
                ->whereDate('queue_date', $activeTicket->queue_date)
                ->where('status', QueueTicket::STATUS_WAITING);

            $waitingCount = (clone $queue)->count();

            if ($activeTicket->status === QueueTicket::STATUS_WAITING) {
                $aheadCount = (clone $queue)
                    ->where('ticket_number', '<', $activeTicket->ticket_number)
                    ->count();
                $queueProgress = $waitingCount > 0
                    ? (int) round((($waitingCount - $aheadCount) / $waitingCount) * 100)
                    : 100;
                $estimatedWaitMinutes = $aheadCount * $activeTicket->equipment->estimated_duration_minutes;
            } else {
                $queueProgress = 100;
            }
        }

        $queueHistory = $user->queueTickets()
            ->with('equipment.gymZone')
            ->whereDate('queue_date', today())
            ->latest('queued_at')
            ->get();

        $availableEquipment = Equipment::query()
            ->where('is_active', true)
            ->with('gymZone')
            ->withCount([
                'queueTickets as active_queue_count' => fn ($query) => $query
                    ->whereDate('queue_date', today())
                    ->whereIn('status', QueueTicket::ACTIVE_STATUSES),
            ])
            ->orderBy('name')
            ->get();

        return view('status-antrean', [
            'user' => $user,
            'activeTicket' => $activeTicket,
            'queueHistory' => $queueHistory,
            'availableEquipment' => $availableEquipment,
            'aheadCount' => $aheadCount,
            'waitingCount' => $waitingCount,
            'estimatedWaitMinutes' => $estimatedWaitMinutes,
            'queueProgress' => $queueProgress,
        ]);
    }

    public function store(StoreQueueTicketRequest $request): RedirectResponse
    {
        $ticket = DB::transaction(function () use ($request): QueueTicket {
            $user = User::query()
                ->whereKey($request->user()->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $equipment = Equipment::query()
                ->whereKey($request->integer('equipment_id'))
                ->lockForUpdate()
                ->firstOrFail();

            if (! $equipment->is_active) {
                throw ValidationException::withMessages([
                    'equipment_id' => 'Peralatan ini sedang tidak tersedia.',
                ]);
            }

            if ($user->queueTickets()
                ->whereDate('queue_date', today())
                ->whereIn('status', QueueTicket::ACTIVE_STATUSES)
                ->exists()) {
                throw ValidationException::withMessages([
                    'equipment_id' => 'Selesaikan atau batalkan antrean aktif Anda sebelum mengambil antrean baru.',
                ]);
            }

            $queueDate = today()->toDateString();
            $activeTicketCount = $equipment->queueTickets()
                ->whereDate('queue_date', $queueDate)
                ->whereIn('status', QueueTicket::ACTIVE_STATUSES)
                ->count();

            if ($activeTicketCount >= $equipment->queue_limit) {
                throw ValidationException::withMessages([
                    'equipment_id' => 'Antrean peralatan ini sedang penuh.',
                ]);
            }

            $ticketNumber = ((int) $equipment->queueTickets()
                ->whereDate('queue_date', $queueDate)
                ->max('ticket_number')) + 1;

            return $equipment->queueTickets()->create([
                'user_id' => $user->getKey(),
                'queue_date' => $queueDate,
                'ticket_number' => $ticketNumber,
                'status' => QueueTicket::STATUS_WAITING,
                'queued_at' => now(),
            ]);
        });

        return redirect()
            ->route('status.antrean')
            ->with('status', 'queue-created')
            ->with('ticket_id', $ticket->getKey());
    }

    public function destroy(Request $request, QueueTicket $queueTicket): RedirectResponse
    {
        $ownedTicket = QueueTicket::query()
            ->whereBelongsTo($request->user())
            ->whereKey($queueTicket->getKey())
            ->firstOrFail();

        abort_unless(
            in_array($ownedTicket->status, [QueueTicket::STATUS_WAITING, QueueTicket::STATUS_CALLED], true),
            409,
            'Antrean yang sedang digunakan tidak dapat dibatalkan.',
        );

        $ownedTicket->update([
            'status' => QueueTicket::STATUS_CANCELLED,
            'cancelled_at' => now(),
        ]);

        return redirect()->route('status.antrean')->with('status', 'queue-cancelled');
    }
}
