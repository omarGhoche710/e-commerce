@extends('Frontend.master')

@section('title', 'Ticket #' . $ticket->ticket_number)

@section('content')
    <style>
        .ticket-detail-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #0e8ce4;
            text-decoration: none;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            transition: all 0.2s;
        }

        .back-link:hover {
            color: #0c7acc;
            gap: 0.75rem;
        }

        .ticket-header-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            padding: 2rem;
            margin-bottom: 1.5rem;
        }

        .ticket-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .ticket-number {
            font-size: 0.9rem;
            color: #6b7280;
            font-weight: 600;
        }

        .status-badge {
            padding: 0.4rem 1rem;
            border-radius: 2rem;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .status-badge.open {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-badge.in-progress {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .status-badge.resolved {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-badge.closed {
            background-color: #f3f4f6;
            color: #374151;
        }

        .priority-badge {
            padding: 0.4rem 1rem;
            border-radius: 2rem;
            font-size: 0.875rem;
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

        .ticket-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 1rem;
        }

        .ticket-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .info-label {
            font-size: 0.8rem;
            color: #9ca3af;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .info-value {
            font-size: 0.95rem;
            color: #374151;
            font-weight: 500;
        }

        .ticket-description-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            padding: 2rem;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 1rem;
        }

        .description-text {
            color: #374151;
            line-height: 1.7;
            white-space: pre-wrap;
        }

        .replies-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            padding: 2rem;
            margin-bottom: 1.5rem;
        }

        .reply-item {
            display: flex;
            gap: 1rem;
            padding: 1.5rem;
            background: #f9fafb;
            border-radius: 0.75rem;
            margin-bottom: 1rem;
            border-left: 3px solid #e5e7eb;
        }

        .reply-item.admin-reply {
            background: #eff6ff;
            border-left-color: #0e8ce4;
        }

        .reply-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #0e8ce4;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .reply-avatar.admin {
            background: #059669;
        }

        .reply-content {
            flex: 1;
        }

        .reply-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .reply-author {
            font-weight: 600;
            color: #1f2937;
            font-size: 0.95rem;
        }

        .reply-author .badge {
            display: inline-block;
            background: #059669;
            color: white;
            padding: 0.15rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            margin-left: 0.5rem;
        }

        .reply-time {
            font-size: 0.85rem;
            color: #9ca3af;
        }

        .reply-message {
            color: #374151;
            line-height: 1.6;
            white-space: pre-wrap;
        }

        .no-replies {
            text-align: center;
            padding: 2rem;
            color: #9ca3af;
        }

        .reply-form-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            padding: 2rem;
        }

        .form-textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            font-family: inherit;
            resize: vertical;
            min-height: 100px;
            transition: all 0.2s;
        }

        .form-textarea:focus {
            outline: none;
            border-color: #0e8ce4;
            box-shadow: 0 0 0 3px rgba(14, 140, 228, 0.1);
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background-color: #0e8ce4;
            color: white;
            box-shadow: 0 2px 4px rgba(14, 140, 228, 0.3);
        }

        .btn-primary:hover {
            background-color: #0c7acc;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(14, 140, 228, 0.4);
        }

        .btn-danger {
            background-color: #ef4444;
            color: white;
            box-shadow: 0 2px 4px rgba(239, 68, 68, 0.3);
        }

        .btn-danger:hover {
            background-color: #dc2626;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(239, 68, 68, 0.4);
        }

        .btn-disabled {
            background-color: #d1d5db;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .btn-disabled:hover {
            background-color: #d1d5db;
            transform: none;
        }

        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        @media (max-width: 768px) {
            .ticket-meta {
                flex-direction: column;
                align-items: flex-start;
            }

            .ticket-info-grid {
                grid-template-columns: 1fr;
            }

            .reply-item {
                flex-direction: column;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        /* Confirmation Modal */
        .confirm-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.5));
            backdrop-filter: blur(4px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease-out;
        }

        .confirm-overlay.active {
            display: flex;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .confirm-modal {
            background: white;
            border-radius: 1.5rem;
            max-width: 440px;
            width: 90%;
            padding: 0;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: slideUpBounce 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            overflow: hidden;
        }

        @keyframes slideUpBounce {
            from {
                transform: translateY(50px) scale(0.9);
                opacity: 0;
            }

            to {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
        }

        .confirm-header {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            padding: 2rem 2rem 1.5rem;
            text-align: center;
            position: relative;
        }

        .confirm-icon-wrapper {
            width: 80px;
            height: 80px;
            margin: 0 auto 1rem;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 16px rgba(245, 158, 11, 0.2);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .confirm-icon {
            font-size: 3rem;
        }

        .confirm-body {
            padding: 2rem;
        }

        .confirm-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            text-align: center;
            margin-bottom: 0.75rem;
        }

        .confirm-message {
            color: #6b7280;
            text-align: center;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .confirm-warning {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 0.75rem 1rem;
            margin-top: 1.5rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            color: #92400e;
        }

        .confirm-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .confirm-actions .btn {
            flex: 1;
            padding: 0.875rem;
            font-size: 1rem;
            border-radius: 0.75rem;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-cancel-modal {
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #e5e7eb;
        }

        .btn-cancel-modal:hover {
            background: #e5e7eb;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .btn-confirm-close {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            border: none;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .btn-confirm-close:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.4);
        }

        .btn-confirm-close:active {
            transform: translateY(0);
        }

        @media (max-width: 480px) {
            .confirm-modal {
                width: 95%;
                margin: 1rem;
            }

            .confirm-actions {
                flex-direction: column;
            }
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }
    </style>

    <div class="ticket-detail-container">

        <!-- Back Link -->
        <a href="{{ route('tickets.index') }}" class="back-link">
            <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Tickets
        </a>

        <!-- Success Message -->
        @if(session('success'))
            <div id="successMessage" class="alert alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif

        <!-- Ticket Header Card -->
        <div class="ticket-header-card">
            <div class="ticket-meta">
                <span class="ticket-number">#{{ $ticket->ticket_number }}</span>
                <span class="status-badge {{ $ticket->status }}">{{ $ticket->status_label }}</span>
                <span class="priority-badge {{ $ticket->priority }}">{{ $ticket->priority_label }}</span>
            </div>

            <h1 class="ticket-title">{{ $ticket->subject }}</h1>

            <div class="ticket-info-grid">
                <div class="info-item">
                    <span class="info-label">Category</span>
                    <span class="info-value">{{ $ticket->category_label }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Created</span>
                    <span class="info-value">{{ $ticket->created_at->format('M d, Y h:i A') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Last Updated</span>
                    <span class="info-value">{{ $ticket->updated_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>

        <!-- Description Card -->
        <div class="ticket-description-card">
            <h2 class="section-title">Description</h2>
            <p class="description-text">{{ $ticket->description }}</p>
        </div>

        <!-- Replies Card -->
        <div class="replies-card">
            <h2 class="section-title">Conversation ({{ $ticket->replies->count() }})</h2>

            @if($ticket->replies->count() > 0)
                @foreach($ticket->replies as $reply)
                    <div class="reply-item {{ $reply->is_admin ? 'admin-reply' : '' }}">
                        <div class="reply-avatar {{ $reply->is_admin ? 'admin' : '' }}">
                            {{ strtoupper(substr($reply->user->name, 0, 1)) }}
                        </div>
                        <div class="reply-content">
                            <div class="reply-header">
                                <span class="reply-author">
                                    {{ $reply->user->name }}
                                    @if($reply->is_admin)
                                        <span class="badge">Support Team</span>
                                    @endif
                                </span>
                                <span class="reply-time">{{ $reply->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="reply-message">{{ $reply->message }}</p>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="no-replies">
                    <p>No replies yet. Add a reply below to continue the conversation.</p>
                </div>
            @endif
        </div>

        <!-- Reply Form Card (only if ticket is not closed) -->
        @if($ticket->status != 'closed')
            <div class="reply-form-card">
                <h2 class="section-title">Add Reply</h2>
                <form action="{{ route('tickets.reply', $ticket->id) }}" method="POST">
                    @csrf
                    <textarea class="form-textarea" name="message" placeholder="Type your message here..."></textarea>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            Send Reply
                        </button>

                        @if($ticket->status != 'closed')
                            <button type="button" class="btn btn-danger" onclick="closeTicket({{ $ticket->id }})">
                                <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                                    </path>
                                </svg>
                                Close Ticket
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        @else
            <div class="reply-form-card" style="text-align: center; color: #9ca3af;">
                <p>This ticket is closed. You cannot add more replies.</p>
            </div>
        @endif

    </div>

    <!-- Confirmation Modal -->
    <div class="confirm-overlay" id="confirmModal">
        <div class="confirm-modal">
            <div class="confirm-header">
                <div class="confirm-icon-wrapper">
                    <div class="confirm-icon">⚠️</div>
                </div>
            </div>

            <div class="confirm-body">
                <h3 class="confirm-title">Close This Ticket?</h3>
                <p class="confirm-message">
                    Are you sure you want to close this support ticket? This action will prevent any further replies from
                    being added.
                </p>

                <div class="confirm-warning">
                    <strong>⚡ Note:</strong> Once closed, you won't be able to reopen or add more messages to this
                    conversation.
                </div>

                <div class="confirm-actions">
                    <button type="button" class="btn btn-cancel-modal" onclick="cancelClose()">
                        Cancel
                    </button>
                    <button type="button" class="btn btn-confirm-close" onclick="confirmClose()">
                        Yes, Close Ticket
                    </button>
                </div>
            </div>
        </div>
    </div>


    <script>
        let ticketToClose = null;

        // Auto-hide success message
        @if(session('success'))
            setTimeout(function () {
                const successMsg = document.getElementById('successMessage');
                if (successMsg) {
                    successMsg.style.opacity = '0';
                    setTimeout(function () {
                        successMsg.remove();
                    }, 500);
                }
            }, 3000);
        @endif

        // Auto-hide error message
        @if(session('error'))
            setTimeout(function () {
                const errorMsg = document.getElementById('errorMessage');
                if (errorMsg) {
                    errorMsg.style.opacity = '0';
                    setTimeout(function () {
                        errorMsg.remove();
                    }, 500);
                }
            }, 5000);
        @endif

            function closeTicket(ticketId) {
                ticketToClose = ticketId;
                document.getElementById('confirmModal').classList.add('active');
                document.body.style.overflow = 'hidden';
            }

        function cancelClose() {
            ticketToClose = null;
            document.getElementById('confirmModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        function confirmClose() {
            if (ticketToClose) {
                // Show loading on button
                const confirmBtn = document.querySelector('.btn-confirm-close');
                confirmBtn.innerHTML = '<span style="display: inline-block; animation: spin 1s linear infinite;">⏳</span> Closing...';
                confirmBtn.disabled = true;

                // Create form and submit
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/support/tickets/' + ticketToClose + '/close';

                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';

                form.appendChild(csrfToken);
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Close modal on clicking outside
        document.getElementById('confirmModal')?.addEventListener('click', function (e) {
            if (e.target === this) {
                cancelClose();
            }
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && document.getElementById('confirmModal').classList.contains('active')) {
                cancelClose();
            }
        });
    </script>

@endsection
