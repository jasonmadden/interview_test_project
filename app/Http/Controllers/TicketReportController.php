<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketReportController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewReport', Ticket::class);

        $tickets = Ticket::query()
            ->with('creator:id,name')
            ->where('organization_id', $request->user()->organization_id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(12)
            ->get();

        return view('reports.tickets.index', compact('tickets'));
    }
}
