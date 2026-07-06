@extends('backend.master')

@section('title', 'Ticket Details - #' . $ticket->ticket_number)

@section('style')
    <style>
        /* Ticket Header Card */
        .ticket-header-card {
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-bottom: 1.5rem;
        }

        .ticket-meta-row {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .ticket-number {
            font-size: 0.95rem;
            color: #6b7280;
            font-weight: 700;
            font-family: 'Courier New', monospace;
        }

        .status-badge {
            display: inline-block;
            padding: 0.4rem 1rem;
            border-radius: 2rem;
            font-size: 0.875rem;
            font-weight: 600;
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
            margin-bottom: 1.5rem;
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
            font-size: 0.75rem;
            color: #9ca3af;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .info-value {
            font-size: 0.95rem;
            color: #374151;
            font-weight: 600;
        }

        /* Description Card */
        .description-card {
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 1rem;
        }

        .description-text {
            color: #374151;
            line-height: 1.7;
            white-space: pre-wrap;
        }

        /* Conversation Card */
        .conversation-card {
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-bottom: 1.5rem;
        }

        .conversation-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        .reply-item.user-reply {
            background: #fef3c7;
            border-left-color: #f59e0b;
        }

        .reply-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #6b7280;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
            font-size: 1.1rem;
        }

        .reply-avatar.admin {
            background: #059669;
        }

        .reply-avatar.user {
            background: #f59e0b;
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
            font-weight: 700;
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
            font-weight: 600;
        }

        .reply-author .user-badge {
            background: #f59e0b;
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
            padding: 3rem 2rem;
            color: #9ca3af;
        }

        /* Reply Form */
        .reply-form-card {
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-bottom: 1.5rem;
        }

        .form-textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            font-family: inherit;
            resize: vertical;
            min-height: 120px;
            transition: all 0.2s;
        }

        .form-textarea:focus {
            outline: none;
            border-color: #0e8ce4;
            box-shadow: 0 0 0 3px rgba(14, 140, 228, 0.1);
        }

        .form-help {
            font-size: 0.85rem;
            color: #6b7280;
            margin-top: 0.5rem;
        }

        .btn-submit {
            background-color: #0e8ce4;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
        }

        .btn-submit:hover {
            background-color: #0c7acc;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(14, 140, 228, 0.3);
        }

        /* Actions Card */
        .actions-card {
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 2rem;
        }

        .btn-group {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            text-decoration: none;
        }

        .btn-primary {
            background-color: #0e8ce4;
            color: white;
        }

        .btn-primary:hover {
            background-color: #0c7acc;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(14, 140, 228, 0.3);
            color: white;
            text-decoration: none;
        }

        .btn-success {
            background-color: #10b981;
            color: white;
        }

        .btn-success:hover {
            background-color: #059669;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(16, 185, 129, 0.3);
            color: white;
            text-decoration: none;
        }

        .btn-warning {
            background-color: #f59e0b;
            color: white;
        }

        .btn-warning:hover {
            background-color: #d97706;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(245, 158, 11, 0.3);
            color: white;
            text-decoration: none;
        }

        .btn-danger {
            background-color: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background-color: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);
            color: white;
            text-decoration: none;
        }

        .btn-secondary {
            background-color: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #4b5563;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(107, 114, 128, 0.3);
            color: white;
            text-decoration: none;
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
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3);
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
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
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
            box-shadow: 0 8px 16px rgba(239, 68, 68, 0.2);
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
            background: #fee2e2;
            border-left: 4px solid #ef4444;
            padding: 0.75rem 1rem;
            margin-top: 1.5rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            color: #991b1b;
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

        .btn-confirm-delete {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            border: none;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .btn-confirm-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.4);
        }

        .btn-confirm-delete:active {
            transform: translateY(0);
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
@endsection

@section('content')
    <div class="sl-mainpanel">
        <nav class="breadcrumb sl-breadcrumb">
            <a class="breadcrumb-item" href="{{ route('admin.tickets.index') }}">Tickets</a>
            <span class="breadcrumb-item active">#{{ $ticket->ticket_number }}</span>
        </nav>

        <div class="sl-pagebody">

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert" style="background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca;">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <!-- Ticket Header -->
            <div class="ticket-header-card">
                <div class="ticket-meta-row">
                    <span class="ticket-number">#{{ $ticket->ticket_number }}</span>
                    <span class="status-badge {{ $ticket->status }}">{{ $ticket->status_label }}</span>
                    <span class="priority-badge {{ $ticket->priority }}">{{ $ticket->priority_label }}</span>
                </div>

                <h1 class="ticket-title">{{ $ticket->subject }}</h1>

                <div class="ticket-info-grid">
                    <div class="info-item">
                        <span class="info-label">User</span>
                        <span class="info-value">{{ $ticket->user->name }}</span>
                    </div>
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

            <!-- Description -->
            <div class="description-card">
                <h2 class="section-title">Description</h2>
                <p class="description-text">{{ $ticket->description }}</p>
            </div>

            <!-- Conversation -->
            <div class="conversation-card">
                <div class="conversation-header">
                    <h2 class="section-title" style="margin-bottom: 0;">Conversation ({{ $ticket->replies->count() }})</h2>
                </div>

                @if($ticket->replies->count() > 0)
                    @foreach($ticket->replies as $reply)
                        <div class="reply-item {{ $reply->is_admin ? 'admin-reply' : 'user-reply' }}">
                            <div class="reply-avatar {{ $reply->is_admin ? 'admin' : 'user' }}">
                                {{ strtoupper(substr($reply->user->name, 0, 1)) }}
                            </div>
                            <div class="reply-content">
                                <div class="reply-header">
                                    <span class="reply-author">
                                        {{ $reply->user->name }}
                                        @if($reply->is_admin)
                                            <span class="badge">Admin</span>
                                        @else
                                            <span class="badge user-badge">User</span>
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
                        <p>No replies yet. Be the first to respond!</p>
                    </div>
                @endif
            </div>

            <!-- Reply Form (للأدمن فقط) -->
            @if($ticket->status != 'closed')
                <div class="reply-form-card">
                    <h2 class="section-title">Add Reply</h2>

                    @if($errors->any())
                        <div class="alert"
                            style="background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; margin-bottom: 1rem;">
                            <strong>⚠️ Please fix the following errors:</strong>
                            <ul style="margin: 0.5rem 0 0 0; padding-left: 1.5rem;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.tickets.reply', $ticket->id) }}" method="POST">
                        @csrf
                        <textarea class="form-textarea" name="message" placeholder="Type your response to the user..."
                            required>{{ old('message') }}</textarea>
                        <div class="form-help">Your reply will be sent to {{ $ticket->user->name }}</div>

                        <div style="margin-top: 1rem;">
                            <button type="submit" class="btn-submit">
                                <i class="fa fa-paper-plane"></i>
                                Send Reply
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <div class="reply-form-card" style="text-align: center;">
                    <div style="color: #9ca3af; margin-bottom: 1.5rem;">
                        <i class="fa fa-lock" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                        <p style="font-size: 1.1rem; font-weight: 600; color: #6b7280; margin-bottom: 0.5rem;">This ticket is
                            closed</p>
                        <p style="font-size: 0.875rem;">You cannot add more replies to a closed ticket.</p>
                    </div>

                    <form action="{{ route('admin.tickets.reopen', $ticket->id) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-submit" style="background-color: #10b981;">
                            <i class="fa fa-unlock"></i>
                            Reopen Ticket
                        </button>
                    </form>
                </div>
            @endif

            <!-- Admin Actions -->
            <div class="actions-card">
                <h2 class="section-title">Admin Actions</h2>
                <div class="btn-group">

                    @if($ticket->status == 'closed')
                        <!-- زر Reopen لو التذكرة مقفولة -->
                        <form action="{{ route('admin.tickets.reopen', $ticket->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-unlock"></i>
                                Reopen Ticket
                            </button>
                        </form>
                    @else
                        <!-- باقي الأزرار لو التذكرة مش مقفولة -->
                        @if($ticket->status != 'in_progress')
                            <form action="{{ route('admin.tickets.updateStatus', $ticket->id) }}" method="POST"
                                style="display: inline;">
                                @csrf
                                <input type="hidden" name="status" value="in_progress">
                                <button type="submit" class="btn btn-warning">
                                    <i class="fa fa-clock"></i>
                                    Mark as In Progress
                                </button>
                            </form>
                        @endif

                        @if($ticket->status != 'resolved')
                            <form action="{{ route('admin.tickets.updateStatus', $ticket->id) }}" method="POST"
                                style="display: inline;">
                                @csrf
                                <input type="hidden" name="status" value="resolved">
                                <button type="submit" class="btn btn-success">
                                    <i class="fa fa-check"></i>
                                    Mark as Resolved
                                </button>
                            </form>
                        @endif

                        @if($ticket->status != 'closed')
                            <form action="{{ route('admin.tickets.updateStatus', $ticket->id) }}" method="POST"
                                style="display: inline;">
                                @csrf
                                <input type="hidden" name="status" value="closed">
                                <button type="submit" class="btn btn-secondary">
                                    <i class="fa fa-times-circle"></i>
                                    Close Ticket
                                </button>
                            </form>
                        @endif
                    @endif

                    <button type="button" class="btn btn-danger" onclick="openDeleteModal()">
                        <i class="fa fa-trash"></i>
                        Delete Ticket
                    </button>

                    <a href="{{ route('admin.tickets.index') }}" class="btn" style="background: #f3f4f6; color: #374151;">
                        <i class="fa fa-arrow-left"></i>
                        Back to List
                    </a>
                </div>
            </div>

        </div><!-- sl-pagebody -->
    </div><!-- sl-mainpanel -->

    <!-- Delete Confirmation Modal -->
    <div class="confirm-overlay" id="deleteModal">
        <div class="confirm-modal">
            <div class="confirm-header">
                <div class="confirm-icon-wrapper">
                    <div class="confirm-icon">🗑️</div>
                </div>
            </div>

            <div class="confirm-body">
                <h3 class="confirm-title">Delete This Ticket?</h3>
                <p class="confirm-message">
                    Are you sure you want to permanently delete ticket <strong>#{{ $ticket->ticket_number }}</strong>?
                </p>

                <div class="confirm-warning">
                    <strong>⚠️ Warning:</strong> This action cannot be undone. All messages and data associated with this
                    ticket will be permanently deleted.
                </div>

                <div class="confirm-actions">
                    <button type="button" class="btn btn-cancel-modal" onclick="cancelDelete()">
                        Cancel
                    </button>
                    <button type="button" class="btn btn-confirm-delete" onclick="confirmDelete()">
                        Yes, Delete It
                    </button>
                </div>
            </div>
        </div>
    </div>

    <form id="deleteForm" action="{{ route('admin.tickets.destroy', $ticket->id) }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
@endsection

@section('js')
    <script>
        // Auto-hide success message after 3 seconds
        @if(session('success'))
            setTimeout(function () {
                const successMsg = document.querySelector('.alert-success');
                if (successMsg) {
                    successMsg.style.transition = 'opacity 0.5s ease-out';
                    successMsg.style.opacity = '0';
                    setTimeout(function () {
                        successMsg.remove();
                    }, 500);
                }
            }, 3000);
        @endif

        // Auto-hide error message after 5 seconds
        @if(session('error'))
            setTimeout(function () {
                const errorMsg = document.querySelector('.alert[style*="fee2e2"]');
                if (errorMsg) {
                    errorMsg.style.transition = 'opacity 0.5s ease-out';
                    errorMsg.style.opacity = '0';
                    setTimeout(function () {
                        errorMsg.remove();
                    }, 500);
                }
            }, 5000);
        @endif

            // Delete Modal Functions
            function openDeleteModal() {
                document.getElementById('deleteModal').classList.add('active');
                document.body.style.overflow = 'hidden';
            }

        function cancelDelete() {
            document.getElementById('deleteModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        function confirmDelete() {
            const confirmBtn = document.querySelector('.btn-confirm-delete');
            confirmBtn.innerHTML = '<span style="display: inline-block; animation: spin 1s linear infinite;">⏳</span> Deleting...';
            confirmBtn.disabled = true;

            document.getElementById('deleteForm').submit();
        }

        // Close modal on clicking outside
        document.getElementById('deleteModal')?.addEventListener('click', function (e) {
            if (e.target === this) {
                cancelDelete();
            }
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && document.getElementById('deleteModal').classList.contains('active')) {
                cancelDelete();
            }
        });
    </script>
@endsection
