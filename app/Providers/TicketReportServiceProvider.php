<?php

namespace App\Providers;

use App\Contracts\TicketSummaryRepository;
use App\Repositories\EloquentTicketSummaryRepository;
use App\Services\TicketSummaryService;
use Illuminate\Support\ServiceProvider;

class TicketReportServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            TicketSummaryRepository::class,
            EloquentTicketSummaryRepository::class
        );

        $this->app->singleton(
            TicketSummaryService::class,
            fn ($app) => new TicketSummaryService(
                $app->make(TicketSummaryRepository::class),
                config('ticket-reports.summary.cache_seconds')
            )
        );
    }
}
