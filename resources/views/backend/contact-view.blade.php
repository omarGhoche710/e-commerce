@extends('backend.master')

@section('title', 'Contact')

@section('content')
    <div class="sl-mainpanel">
        <nav class="breadcrumb sl-breadcrumb">
            <a class="breadcrumb-item" href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-item active">Contact</span>
        </nav>

        <div class="sl-pagebody">
            <div class="sl-page-title">
                <h5>Contact Information</h5>
            </div><!-- sl-page-title -->

            <div class="card pd-20 pd-sm-40 mg-t-50">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-primary mg-b-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($contacts as $val)
                                <tr>
                                    <td>{{ $val->id }}</td>
                                    <td>{{ $val->name }}</td>
                                    <td><a href="mailto:{{ $val->email }}">{{ $val->email }}</a></td>
                                    <td><a href="tel:{{ $val->phone }}">{{ $val->phone }}</a></td>
                                    <td>{{ $val->subject }}</td>
                                    <td>{{ mb_substr($val->message, 0, 10) }}...</td>
                                    <td>
                                        <div class="d-flex">
                                            <a href="#" class="btn btn-outline-dark flex-fill mr-1 viewMessage"
                                                data-message="{{ e($val->message) }}" data-name="{{ e($val->name) }}"
                                                data-subject="{{ e($val->subject) }}">
                                                View Message
                                            </a>

                                            <a href="#" class="btn btn-outline-danger flex-fill ml-1 deleteContact"
                                                data-id="{{ $val->id }}">
                                                Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $contacts->links('pagination::bootstrap-4') }}
                </div><!-- table-responsive -->
            </div><!-- card -->
        </div><!-- sl-pagebody -->
    </div><!-- sl-mainpanel -->

    <!-- Message Modal -->
    <div class="modal fade" id="messageModal" tabindex="-1" role="dialog" aria-labelledby="messageModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="messageModalLabel">Message Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <strong>From:</strong> <span id="modalName"></span>
                    </div>
                    <div class="mb-3">
                        <strong>Subject:</strong> <span id="modalSubject"></span>
                    </div>
                    <div>
                        <strong>Message:</strong>
                        <p id="modalMessage" class="mt-2" style="white-space: pre-wrap;"></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this contact message?</p>
                    <p class="text-muted mb-0">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script type="module">
        import Toast from "{{ asset('backend/js/Tools.js') }}";
        $(document).ready(function () {
            // View Message Modal
            $('.viewMessage').click(function (e) {
                e.preventDefault();
                var message = $(this).data('message');
                var name = $(this).data('name');
                var subject = $(this).data('subject');

                $('#modalName').text(name);
                $('#modalSubject').text(subject);
                $('#modalMessage').text(message);

                $('#messageModal').modal('show');
            });

            // Delete Contact - Show Modal
            var contactIdToDelete = null;

            $('.deleteContact').click(function (e) {
                e.preventDefault();
                contactIdToDelete = $(this).data('id');
                $('#deleteModal').modal('show');
            });

            // Confirm Delete
            $('#confirmDelete').click(function () {
                if (contactIdToDelete) {
                    $.ajax({
                        url: '/admin/contact/' + contactIdToDelete,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            $('#deleteModal').modal('hide');
                            if (response.status) {
                                Toast.fire({
                                    icon: 'success',
                                    title: response.message
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                alert('Failed to delete the contact message.');
                            }
                        },
                        error: function (xhr) {
                            $('#deleteModal').modal('hide');
                            alert('An error occurred while deleting the contact message.');
                        }
                    });
                }
            });
        });
    </script>
@endsection
