@extends('backend.master')

@section('title', 'Support Tickets')

@section('style')
    <style>
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border-left: 4px solid;
            transition: all 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        .stat-card.total {
            border-left-color: #6b7280;
        }

        .stat-card.open {
            border-left-color: #f59e0b;
        }

        .stat-card.in-progress {
            border-left-color: #3b82f6;
        }

        .stat-card.resolved {
            border-left-color: #10b981;
        }

        .stat-card.closed {
            border-left-color: #9ca3af;
        }

        .stat-label {
            font-size: 0.875rem;
            color: #6b7280;
            font-weight: 600;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.25rem;
        }

        .stat-card.total .stat-value {
            color: #374151;
        }

        .stat-card.open .stat-value {
            color: #f59e0b;
        }

        .stat-card.in-progress .stat-value {
            color: #3b82f6;
        }

        .stat-card.resolved .stat-value {
            color: #10b981;
        }

        .stat-card.closed .stat-value {
            color: #9ca3af;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1f2937;
        }

        /* Tickets Card */
        .tickets-card {
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .tickets-table {
            width: 100%;
            border-collapse: collapse;
        }

        .tickets-table thead {
            background-color: #f9fafb;
            border-bottom: 2px solid #e5e7eb;
        }

        .tickets-table th {
            padding: 1rem 1.5rem;
            text-align: left;
            font-size: 0.875rem;
            font-weight: 700;
            color: #374151;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .tickets-table tbody tr {
            border-bottom: 1px solid #f3f4f6;
            transition: all 0.2s;
        }

        .tickets-table tbody tr:hover {
            background-color: #f9fafb;
        }

        .tickets-table td {
            padding: 1.25rem 1.5rem;
            font-size: 0.95rem;
        }

        .ticket-number {
            font-weight: 700;
            color: #0e8ce4;
            font-family: 'Courier New', monospace;
        }

        .ticket-subject {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.25rem;
        }

        .ticket-user {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .status-badge {
            display: inline-block;
            padding: 0.375rem 0.875rem;
            border-radius: 2rem;
            font-size: 0.8125rem;
            font-weight: 600;
            text-align: center;
        }

        .status-badge.open {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-badge.in_progress {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .status-badge.resolved {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-badge.closed {
            background-color: #f3f4f6;
            color: #6b7280;
        }

        .priority-badge {
            display: inline-block;
            padding: 0.375rem 0.875rem;
            border-radius: 2rem;
            font-size: 0.8125rem;
            font-weight: 600;
        }

        .priority-badge.high {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .priority-badge.medium {
            background-color: #fef3c7;
            color: #92400e;
        }

        .priority-badge.low {
            background-color: #f3f4f6;
            color: #6b7280;
        }

        .btn-view {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background-color: #0e8ce4;
            color: white;
            border-radius: 0.375rem;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-view:hover {
            background-color: #0c7acc;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(14, 140, 228, 0.3);
            color: white;
            text-decoration: none;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.3;
        }

        .empty-state-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #6b7280;
            margin-bottom: 0.5rem;
        }

        .empty-state-text {
            color: #9ca3af;
        }
    </style>
@endsection

@section('content')
    <div class="sl-mainpanel">
        <nav class="breadcrumb sl-breadcrumb">
            <a class="breadcrumb-item" href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-item active">Support Tickets</span>
        </nav>

        <div class="sl-pagebody">

            <!-- Success Message -->
            @if(session('success'))
                <div id="successMessage" class="alert alert-success"
                    style="background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">Support Tickets</h1>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card total">
                    <div class="stat-label">Total Tickets</div>
                    <div class="stat-value">{{ $stats['total'] }}</div>
                </div>

                <div class="stat-card open">
                    <div class="stat-label">Open</div>
                    <div class="stat-value">{{ $stats['open'] }}</div>
                </div>

                <div class="stat-card in-progress">
                    <div class="stat-label">In Progress</div>
                    <div class="stat-value">{{ $stats['in_progress'] }}</div>
                </div>

                <div class="stat-card resolved">
                    <div class="stat-label">Resolved</div>
                    <div class="stat-value">{{ $stats['resolved'] }}</div>
                </div>

                <div class="stat-card closed">
                    <div class="stat-label">Closed</div>
                    <div class="stat-value">{{ $stats['closed'] }}</div>
                </div>
            </div>

            <!-- Tickets Table -->
            <div class="tickets-card">
                @if($tickets->count() > 0)
                    <table class="tickets-table">
                        <thead>
                            <tr>
                                <th>Ticket</th>
                                <th>Subject & User</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Created</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tickets as $ticket)
                                <tr>
                                    <td>
                                        <span class="ticket-number">#{{ $ticket->ticket_number }}</span>
                                    </td>
                                    <td>
                                        <div class="ticket-subject">{{ $ticket->subject }}</div>
                                        <div class="ticket-user">{{ $ticket->user->name }}</div>
                                    </td>
                                    <td>
                                        <span class="status-badge {{ $ticket->status }}">
                                            {{ $ticket->status_label }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="priority-badge {{ $ticket->priority }}">
                                            {{ $ticket->priority_label }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $ticket->created_at->format('M d, Y') }}<br>
                                        <small style="color: #9ca3af;">{{ $ticket->created_at->format('h:i A') }}</small>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.tickets.show', $ticket->id) }}" class="btn-view">
                                            <i class="fa fa-eye"></i>
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon">📭</div>
                        <div class="empty-state-title">No Tickets Found</div>
                        <div class="empty-state-text">There are no support tickets at the moment.</div>
                    </div>
                @endif
            </div>

        </div><!-- sl-pagebody -->
    </div><!-- sl-mainpanel -->
@endsection

@section('js')
    <script>
        // Auto-hide success message after 3 seconds
        @if(session('success'))
            setTimeout(function () {
                const successMsg = document.getElementById('successMessage');
                if (successMsg) {
                    successMsg.style.transition = 'opacity 0.5s ease-out';
                    successMsg.style.opacity = '0';
                    setTimeout(function () {
                        successMsg.remove();
                    }, 500);
                }
            }, 3000);
        @endif
    </script>
@endsection
