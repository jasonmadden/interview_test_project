<?php

namespace App\Repositories;

use App\Contracts\TicketSummaryRepository;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;

class EloquentTicketSummaryRepository implements TicketSummaryRepository
{
    public function totalsByStatus(int $organizationId): array
    {
        return Ticket::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->where('organization_id', $organizationId)
            ->groupBy('status')
            ->get()
            ->map(fn (Ticket $ticket): array => [
                'status' => $ticket->status,
                'total' => (int) $ticket->total,
            ])
            ->all();
    }
}
