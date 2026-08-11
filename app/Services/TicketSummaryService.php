<?php

namespace App\Services;

use App\Contracts\TicketSummaryRepository;
use App\Models\Ticket;
use Illuminate\Support\Facades\Cache;

class TicketSummaryService
{
    public function __construct(
        private TicketSummaryRepository $repository,
        private int $cacheTtlSeconds,
    ) {}

    /**
     * @return array{total: int, totals_by_status: array<int, array{status: string, total: int}>, generated_at: string}
     */
    public function summarize(int $organizationId): array
    {
        return Cache::remember(
            "ticket-reports.summary.{$organizationId}",
            $this->cacheTtlSeconds,
            function () use ($organizationId): array {
                $storedTotals = collect($this->repository->totalsByStatus($organizationId))
                    ->keyBy('status');

                $totalsByStatus = collect(Ticket::STATUSES)
                    ->map(fn (string $status): array => [
                        'status' => $status,
                        'total' => (int) ($storedTotals->get($status)['total'] ?? 0),
                    ])
                    ->all();

                return [
                    'total' => array_sum(array_column($totalsByStatus, 'total')),
                    'totals_by_status' => $totalsByStatus,
                    'generated_at' => now()->utc()->format('Y-m-d\TH:i:s\Z'),
                ];
            }
        );
    }
}
