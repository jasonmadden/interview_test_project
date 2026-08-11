class TicketReportTable {
    constructor(root) {
        this.root = root;
        this.filter = root.querySelector('[data-ticket-status-filter]');
        this.rows = [...root.querySelectorAll('[data-ticket-row]')];
    }

    start() {
        if (!this.filter) {
            return;
        }

        this.filter.addEventListener('change', this.handleStatusChange);
    }

    handleStatusChange(event) {
        this.applyStatus(event.target.value);
    }

    applyStatus(status) {
        this.rows.forEach((row) => {
            row.hidden = status !== '' && row.dataset.status !== status;
        });
    }
}

class TicketSummaryRefresh {
    constructor(root) {
        this.endpoint = root.dataset.summaryUrl;
        this.button = root.querySelector('[data-ticket-summary-refresh]');
        this.message = root.querySelector('[data-ticket-summary-message]');
        this.total = root.querySelector('[data-ticket-summary-total]');
        this.statusTotals = [...root.querySelectorAll('[data-ticket-summary-status]')];
    }

    start() {
        if (!this.button) {
            return;
        }

        this.button.addEventListener('click', () => this.refresh());
    }

    async refresh() {
        this.setMessage('Refreshing summary…');

        try {
            const response = await fetch(this.endpoint, {
                headers: {
                    Accept: 'application/json',
                },
            });

            if (!response.ok) {
                this.setMessage(`Unable to refresh summary (HTTP ${response.status}).`, 'error');

                return;
            }

            const payload = await response.json();
            this.render(payload.data);
            this.setMessage(`Summary generated ${payload.data.generated_at}.`);
        } catch (error) {
            this.setMessage('Unable to refresh summary. Check your connection and try again.', 'error');
        }
    }

    render(summary) {
        this.total.textContent = summary.total;

        const totals = new Map(
            summary.totals_by_status.map((item) => [item.status, item.total])
        );

        this.statusTotals.forEach((element) => {
            element.textContent = totals.get(element.dataset.ticketSummaryStatus) ?? 0;
        });
    }

    setMessage(message, state = '') {
        this.message.textContent = message;
        this.message.dataset.state = state;
    }
}

const ticketReportRoot = document.querySelector('[data-ticket-report]');

if (ticketReportRoot) {
    new TicketReportTable(ticketReportRoot).start();
    new TicketSummaryRefresh(ticketReportRoot).start();
}
