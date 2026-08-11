@extends('layouts.app')

@section('title', 'Ticket report')

@section('content')
    <div
        data-ticket-report
        data-summary-url="{{ route('reports.tickets.summary') }}"
    >
        <div class="page-heading">
            <div>
                <p class="eyebrow">{{ auth()->user()->organization->name }}</p>
                <h1>Ticket report</h1>
            </div>
            <a class="button button--quiet" href="{{ route('tickets.index') }}">Back to tickets</a>
        </div>

        <section class="card report-controls" aria-label="Report controls">
            <div class="field">
                <label for="quick-status-filter">Quick status filter</label>
                <select id="quick-status-filter" data-ticket-status-filter>
                    <option value="">All</option>
                    <option value="open">Open</option>
                    <option value="in_progress">In progress</option>
                    <option value="closed">Closed</option>
                </select>
            </div>
            <button class="button" type="button" data-ticket-summary-refresh>Refresh summary</button>
            <p
                class="report-message"
                data-ticket-summary-message
                role="status"
                aria-live="polite"
            ></p>
        </section>

        <dl class="report-summary" aria-label="Ticket status summary">
            <div class="report-summary__item">
                <dt>Total</dt>
                <dd data-ticket-summary-total>—</dd>
            </div>
            @foreach (\App\Models\Ticket::STATUSES as $status)
                <div class="report-summary__item">
                    <dt>{{ str($status)->replace('_', ' ')->title() }}</dt>
                    <dd data-ticket-summary-status="{{ $status }}">—</dd>
                </div>
            @endforeach
        </dl>

        @if ($tickets->isEmpty())
            <section class="empty-state">
                <h2>No recent tickets</h2>
                <p>There are no tickets available for this organization.</p>
            </section>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Title</th>
                            <th scope="col">Status</th>
                            <th scope="col">Priority</th>
                            <th scope="col">Creator</th>
                            <th scope="col">Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tickets as $ticket)
                            <tr data-ticket-row data-status="{{ $ticket->status }}">
                                <td><a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->title }}</a></td>
                                <td><span class="badge">{{ str($ticket->status)->replace('_', ' ')->title() }}</span></td>
                                <td>{{ ucfirst($ticket->priority) }}</td>
                                <td>{{ $ticket->creator->name }}</td>
                                <td>
                                    <time datetime="{{ $ticket->created_at->toIso8601String() }}">
                                        {{ $ticket->created_at->format('M j, Y g:i A') }}
                                    </time>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
