<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Services\TicketSummaryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketSummaryController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $this->authorize('viewReport', Ticket::class);

        $summary = app(TicketSummaryService::class)
            ->summarize($request->user()->organization_id);

        return response()->json(['data' => $summary]);
    }
}
