<?php

namespace App\Contracts;

interface TicketSummaryRepository
{
    /**
     * @return array<int, array{status: string, total: int}>
     */
    public function totalsByStatus(int $organizationId): array;
}
