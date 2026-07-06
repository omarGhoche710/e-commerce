@extends('Frontend.master')

@section('title', 'My Support Tickets')

@section('content')
    <style>
        .support-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid #f3f4f6;
        }

        .header-title h1 {
            font-size: 2rem;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 0.25rem;
        }

        .header-title p {
            color: #6b7280;
            font-size: 0.95rem;
        }

        .btn-add {
            background-color: #0e8ce4;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 2px 4px rgba(14, 140, 228, 0.3);
            transition: all 0.2s;
        }

        .btn-add:hover {
            background-color: #0c7acc;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(14, 140, 228, 0.4);
        }

        .btn-add svg {
            width: 20px;
            height: 20px;
        }

        .tickets-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .ticket-card {
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            padding: 1.5rem;
            transition: all 0.2s;
            cursor: pointer;
        }

        .ticket-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-color: #0e8ce4;
        }

        .ticket-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .ticket-info {
            flex: 1;
        }

        .ticket-number {
            font-size: 0.875rem;
            color: #6b7280;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .ticket-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }

        .ticket-description {
            color: #6b7280;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .ticket-status {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-left: 1rem;
        }

        .status-badge {
            padding: 0.4rem 1rem;
            border-radius: 2rem;
            font-size: 0.875rem;
            font-weight: 600;
            white-space: nowrap;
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

        .ticket-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid #f3f4f6;
        }

        .ticket-date {
            font-size: 0.875rem;
            color: #9ca3af;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .ticket-category {
            font-size: 0.875rem;
            color: #6b7280;
            background-color: #f9fafb;
            padding: 0.25rem 0.75rem;
            border-radius: 0.375rem;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 0.75rem;
            border: 2px dashed #e5e7eb;
        }

        .empty-state svg {
            width: 80px;
            height: 80px;
            margin: 0 auto 1rem;
            color: #d1d5db;
        }

        .empty-state h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: #6b7280;
            margin-bottom: 1.5rem;
        }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            animation: fadeIn 0.2s ease-out;
        }

        .modal-overlay.active {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .modal-content {
            background: white;
            border-radius: 1rem;
            max-width: 600px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            animation: slideUp 0.3s ease-out;
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #9ca3af;
            cursor: pointer;
            padding: 0.25rem;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.375rem;
            transition: all 0.2s;
        }

        .modal-close:hover {
            background-color: #f3f4f6;
            color: #374151;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .form-label .required {
            color: #ef4444;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 0.625rem 0.875rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: #0e8ce4;
            box-shadow: 0 0 0 3px rgba(14, 140, 228, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
            font-family: inherit;
        }

        .form-help {
            font-size: 0.8rem;
            color: #6b7280;
            margin-top: 0.25rem;
        }

        .modal-footer {
            padding: 1.5rem;
            border-top: 1px solid #e5e7eb;
            display: flex;
            gap: 0.75rem;
            justify-content: flex-end;
        }

        .btn {
            padding: 0.625rem 1.25rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
        }

        .btn-cancel {
            background-color: #f3f4f6;
            color: #374151;
        }

        .btn-cancel:hover {
            background-color: #e5e7eb;
        }

        .btn-submit {
            background-color: #0e8ce4;
            color: white;
            box-shadow: 0 2px 4px rgba(14, 140, 228, 0.3);
        }

        .btn-submit:hover {
            background-color: #0c7acc;
            box-shadow: 0 4px 6px rgba(14, 140, 228, 0.4);
        }

        @media (max-width: 768px) {
            .header-section {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .btn-add {
                width: 100%;
                justify-content: center;
            }

            .ticket-top {
                flex-direction: column;
            }

            .ticket-status {
                margin-left: 0;
                margin-top: 0.5rem;
            }

            .ticket-footer {
                flex-direction: column;
                gap: 0.5rem;
                align-items: flex-start;
            }

            .modal-content {
                margin: 0;
                border-radius: 0;
                max-height: 100vh;
            }

            .modal-footer {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>

    <div class="support-container">

        <!-- Success Message -->
        @if(session('success'))
            <div id="successMessage"
                style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; border: 1px solid #a7f3d0; transition: opacity 0.5s ease-out;">
                ✅ {{ session('success') }}
            </div>
        @endif

        <!-- Error Messages -->
        @if($errors->any())
            <div
                style="background-color: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; border: 1px solid #fecaca;">
                <strong>⚠️ Please fix the following errors:</strong>
                <ul style="margin: 0.5rem 0 0 0; padding-left: 1.5rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Header -->
        <div class="header-section">
            <div class="header-title">
                <h1>My Support Tickets</h1>
                <p>View and manage your support requests</p>
            </div>
            <button class="btn-add" onclick="openNewTicketModal()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                New Ticket
            </button>
        </div>

        <!-- Tickets List -->
        @if($tickets->count() > 0)
            <div class="tickets-list">
                @foreach($tickets as $ticket)
                    <div class="ticket-card" onclick="window.location.href='{{ route('tickets.show', $ticket->id) }}'">
                        <div class="ticket-top">
                            <div class="ticket-info">
                                <div class="ticket-number">#{{ $ticket->ticket_number }}</div>
                                <h3 class="ticket-title">{{ $ticket->subject }}</h3>
                                <p class="ticket-description">
                                    {{ Str::limit($ticket->description, 150) }}
                                </p>
                            </div>
                            <div class="ticket-status">
                                <span class="status-badge {{ $ticket->status }}">
                                    {{ $ticket->status_label }}
                                </span>
                            </div>
                        </div>
                        <div class="ticket-footer">
                            <span class="ticket-date">
                                <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Created {{ $ticket->created_at->diffForHumans() }}
                            </span>
                            <span class="ticket-category">{{ $ticket->category_label }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                <h3>No Tickets Yet</h3>
                <p>You haven't created any support tickets. Click the button above to get started.</p>
            </div>
        @endif

    </div>

    <!-- Modal for New Ticket -->
    <div class="modal-overlay" id="newTicketModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Create New Ticket</h2>
                <button class="modal-close" onclick="closeNewTicketModal()">&times;</button>
            </div>

            <form id="ticketForm" action="{{ route('tickets.store') }}" method="POST">
                @csrf
                <div class="modal-body">

                    <div class="form-group">
                        <label class="form-label">Subject <span class="required">*</span></label>
                        <input type="text" class="form-input" name="subject" placeholder="Brief description of your issue"
                            required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Category <span class="required">*</span></label>
                        <select class="form-select" name="category" required>
                            <option value="">Select a category</option>
                            <option value="billing">Billing & Payments</option>
                            <option value="account">Account & Login</option>
                            <option value="technical">Technical Issue</option>
                            <option value="general">General Question</option>
                            <option value="feature">Feature Request</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Priority <span class="required">*</span></label>
                        <select class="form-select" name="priority" required>
                            <option value="">Select priority</option>
                            <option value="low">Low - General inquiry</option>
                            <option value="medium" selected>Medium - Issue affecting my work</option>
                            <option value="high">High - Urgent issue</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Description <span class="required">*</span></label>
                        <textarea class="form-textarea" name="description"
                            placeholder="Please provide detailed information about your issue..." required></textarea>
                        <div class="form-help">Provide as much detail as possible to help us resolve your issue quickly
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel" onclick="closeNewTicketModal()">Cancel</button>
                    <button type="submit" class="btn btn-submit">Submit Ticket</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Auto-hide success message after 3 seconds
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

            function openNewTicketModal() {
                document.getElementById('newTicketModal').classList.add('active');
                document.body.style.overflow = 'hidden';
            }

        function closeNewTicketModal() {
            document.getElementById('newTicketModal').classList.remove('active');
            document.body.style.overflow = '';
            document.getElementById('ticketForm').reset();
        }

        // Close modal when clicking outside
        document.getElementById('newTicketModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeNewTicketModal();
            }
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeNewTicketModal();
            }
        });
    </script>
@endsection
