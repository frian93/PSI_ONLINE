@extends('layout.app')
@section('title', 'RS Form')
@section('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
    <style>
        #users_table {
            width: 100% !important;
            table-layout: auto;
        }

        #users_table td,
        #users_table th {
            white-space: nowrap;
            padding: 4px 10px;
            line-height: 1.2;
        }

        .badge-outline {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            line-height: 1;
            border-radius: 0.25rem;
        }

        .badge-green {
            color: #198754;
            border: 1px solid #198754;
            background-color: transparent;
        }

        .badge-red {
            color: #dc3545;
            border: 1px solid #dc3545;
            background-color: transparent;
        }

        table td {
            vertical-align: middle !important;
        }

        .card-header {
            border-bottom: none;
        }
    </style>
@endsection
@section('content')

    <div class="d-flex justify-content-between align-items-center mb-2">
        <b class="mb-0">User Management</b>
    </div>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <div class="text-dark">
                <i class="bi bi-funnel-fill me-1"></i>Filters
            </div>
            <small class="text-muted">
                Filter users by branch, position, status, or search
            </small>
        </div>

        <button type="button" class="btn btn-light btn-sm border" id="clear_filters">
            <i class="bi bi-arrow-counterclockwise me-1"></i>
            Clear Filters
        </button>
    </div>
    <div class="row g-3">
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Branch</label>
                <select class="form-select form-select-sm" id="filter_branch">
                    <option value="">All Branches</option>
                    @foreach ($branches as $branch)
                        <option value="{{ $branch->branch_name }}">{{ $branch->branch_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Position</label>
                <select class="form-select form-select-sm" id="filter_positions">
                    <option value="">All Positions</option>
                    @foreach ($positions as $position)
                        <option value="{{ $position->position_name }}">{{ $position->position_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Status</label>
                <select class="form-select form-select-sm" id="filter_status">
                    <option value="">All Status</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="filter-box">
                <label class="form-label">Search</label>
                <input type="text" class="form-control form-control-sm" id="filter_search"
                    placeholder="Name, Email, Branch...">
            </div>
        </div>
    </div>
    <br>
    <div class="d-flex justify-content-end mb-2">
        <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#add_user_modal">
            <i class="bi bi-plus"></i> Add User
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-sm" id="users_table">
            <thead class="table-light">
                <tr>
                    <th class="p-2" style="width: 3%">No</th>
                    <th class="p-2">Name</th>
                    <th class="p-2">Email</th>
                    <th class="p-2">Password</th>
                    <th class="p-2">Branch</th>
                    <th class="p-2">Position</th>
                    <th class="p-2" style="width: 1%">Status</th>
                    <th class="p-2" style="width: 7%">Action</th>

                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <div class="card border mt-4">
        <div class="card-header bg-light">
            <b><i class="bi bi-person-check me-1"></i> User Approver Setup</b>
            <div class="small text-muted">Build an approval chain with as many sequential approvers as needed.</div>
            <div class="small text-muted">Saving a new chain replaces the selected user’s current chain.</div>
        </div>
        <div class="card-body">
            <form id="user_approver_form" class="row g-2 align-items-end mb-3">
                @csrf
                <input type="hidden" id="lookup_id" name="lookup_id">
                <div class="col-md-3">
                    <label for="requestor_id" class="form-label">User</label>
                    <select class="form-select form-select-sm" id="requestor_id" name="requestor_id" required>
                        <option value="">Select user</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>
                <input type="hidden" id="approver_sequence" name="approver_sequence" value="1">
                <div class="col-md-3">
                    <label for="approver_status" class="form-label">Status</label>
                    <select class="form-select form-select-sm" id="approver_status" name="status" required>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="button" class="btn btn-outline-dark btn-sm" id="add_approver_row"><i class="bi bi-plus-lg"></i> Add approver</button>
                    <button type="submit" class="btn btn-dark btn-sm" id="save_user_approver">Save Approval Chain</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm d-none" id="cancel_user_approver_edit">Cancel</button>
                </div>
                <div class="col-12" id="approver_rows" aria-live="polite"></div>
            </form>

            <template id="approver_row_template">
                <div class="approver-row row g-2 align-items-end mb-2">
                    <div class="col-auto"><span class="badge text-bg-secondary approver-step">1</span></div>
                    <div class="col-md-6">
                        <label class="form-label approver-label">Approver 1</label>
                        <select class="form-select form-select-sm approver-select" required>
                            <option value="">Select approver</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto"><button type="button" class="btn btn-outline-danger btn-sm remove-approver-row" aria-label="Remove approver"><i class="bi bi-trash"></i></button></div>
                </div>
            </template>

            <div class="table-responsive">
                <table class="table table-bordered table-sm" id="user_approvers_table" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>User</th>
                            <th>Approver</th>
                            <th>Sequence</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="add_user_modal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-person-fill-add"></i>
                            User Form
                        </h5>
                        <small class="text-muted">
                            Add user information
                        </small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addUserForm">
                    @csrf
                    <div class="modal-body">

                        <div class="mb-3">
                            <label for="userName" class="form-label">Name</label>
                            <input type="text" class="form-control form-control-sm" id="userName" name="userName"
                                placeholder="Enter full name" required>
                        </div>

                        <div class="mb-3">
                            <label for="userEmail" class="form-label">Email</label>
                            <input type="email" class="form-control form-control-sm" id="userEmail" name="userEmail"
                                placeholder="Enter email address" required>
                        </div>

                        <div class="mb-3">
                            <label for="userPassword" class="form-label">Password</label>
                            <input type="text" class="form-control form-control-sm" id="userPassword"
                                name="userPassword" placeholder="Enter password" required>
                        </div>

                        <div class="mb-3">
                            <label for="userBranch" class="form-label">Branch</label>
                            <select class="form-select form-select-sm" id="userBranch" name="userBranch" required>
                                <option value="" selected disabled>Select branch</option>
                                {{-- <option value="WH1">WH1</option>
                                <option value="WH2">WH2</option>
                                <option value="WH3">WH3</option> --}}
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->branch_name }}">{{ $branch->branch_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- <div class="mb-3">
                            <label for="userPosition" class="form-label">Position</label>
                            <input type="text" class="form-control" id="userPosition" placeholder="Enter position"
                                required>
                        </div> --}}

                        <div class="mb-3">
                            <label for="userPosition" class="form-label">Position</label>
                            <select class="form-select form-select-sm" id="userPosition" name="userPosition" required>
                                <option value="" selected disabled>Select Position</option>
                                @foreach ($positions as $position)
                                    <option value="{{ $position->id }}">{{ $position->position_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="userStatus" class="form-label">Status</label>
                            <select class="form-select form-select-sm" id="userStatus" name="userStatus" required>
                                <option value="Active" selected>Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-dark btn-sm"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-dark btn-sm" id="saveUser">Save User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- update modal --}}
    <div class="modal fade" id="update_user_modal" tabindex="-1" aria-labelledby="updateUserModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-person-fill-gear"></i>
                            Update User Form
                        </h5>
                        <small class="text-muted">
                            Update user information
                        </small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="updateUserForm">
                    @csrf
                    <div class="modal-body">
                        <input type="text" class="form-control form-control-sm" id="userId" name="userId" hidden>

                        <div class="mb-3">
                            <label for="updateUserName" class="form-label">Name</label>
                            <input type="text" class="form-control form-control-sm" id="updateUserName"
                                name="updateUserName" placeholder="Enter full name" required>
                        </div>

                        <div class="mb-3">
                            <label for="updateUserEmail" class="form-label">Email</label>
                            <input type="email" class="form-control form-control-sm" id="updateUserEmail"
                                name="updateUserEmail" placeholder="Enter email address" required>
                        </div>

                        <div class="mb-3">
                            <label for="updateUserPassword" class="form-label">Password</label>
                            <input type="text" class="form-control form-control-sm" id="updateUserPassword"
                                name="updateUserPassword" placeholder="Enter password" required>
                        </div>

                        <div class="mb-3">
                            <label for="updateUserBranch" class="form-label">Branch</label>
                            <select class="form-select form-select-sm" id="updateUserBranch" name="updateUserBranch"
                                required>
                                <option value="" selected disabled>Select branch</option>
                                {{-- <option value="WH1">WH1</option>
                                <option value="WH2">WH2</option>
                                <option value="WH3">WH3</option> --}}
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->branch_name }}">{{ $branch->branch_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- <div class="mb-3">
                            <label for="userPosition" class="form-label">Position</label>
                            <input type="text" class="form-control" id="userPosition" placeholder="Enter position"
                                required>
                        </div> --}}

                        <div class="mb-3">
                            <label for="updateUserPosition" class="form-label">Position</label>
                            <select class="form-select form-select-sm" id="updateUserPosition" name="updateUserPosition"
                                required>
                                <option value="" selected disabled>Select Position</option>
                                @foreach ($positions as $position)
                                    <option value="{{ $position->id }}">{{ $position->position_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="updateUserStatus" class="form-label">Status</label>
                            <select class="form-select form-select-sm" id="updateUserStatus" name="updateUserStatus"
                                required>
                                <option value="Active" selected>Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-dark btn-sm"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-dark btn-sm" id="saveUpdateUser">Save User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection


@section('scripts')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/4.0.0/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            const table = $('#users_table').DataTable({
                destroy: true,
                serverSide: false,
                processing: false,
                order: [
                    [0, 'desc']
                ],
                ajax: {
                    url: "{{ route('display_users') }}",
                    type: 'GET',
                },
                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'email'
                    },
                    {
                        data: 'actual_pass',
                        render: function(data, type, row) {
                            if (data) {
                                return data.substring(0, 20);
                            }

                            return '';
                        }
                    },
                    {
                        data: 'branch'
                    },
                    {
                        data: 'position'
                    },
                    {
                        data: 'status'
                    },
                    {
                        data: 'action'
                    },
                ],
                columnDefs: [{
                    targets: 6, // Status column
                    render: function(data, type, row) {
                        if (type === 'filter' || type === 'sort') {
                            return $('<div>').html(data).text().trim();
                        }
                        return data;
                    }
                }],
                drawCallback: function() {
                    $('[data-toggle="tooltip"]').tooltip({
                        delay: {
                            show: 0,
                            hide: 0
                        }
                    });
                }
            });

            const approversTable = $('#user_approvers_table').DataTable({
                processing: true,
                ajax: "{{ route('display_user_approvers') }}",
                order: [[1, 'asc'], [3, 'asc']],
                columns: [
                    { data: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'requestor_name', defaultContent: '' },
                    { data: 'approver_name', defaultContent: '' },
                    { data: 'approver_sequence' },
                    { data: 'status' },
                    { data: 'action', orderable: false, searchable: false }
                ]
            });

            function renumberApproverRows() {
                $('#approver_rows .approver-row').each(function(index) {
                    const number = index + 1;
                    $(this).find('.approver-step').text(number);
                    $(this).find('.approver-label').text('Approver ' + number);
                    $(this).find('.approver-select').attr('name', 'approvers[' + index + '][approver_id]');
                });
            }

            function addApproverRow(selectedApprover = '') {
                const row = $($('#approver_row_template').html());
                row.find('.approver-select').val(String(selectedApprover));
                $('#approver_rows').append(row);
                renumberApproverRows();
            }

            function resetApproverForm() {
                $('#user_approver_form')[0].reset();
                $('#lookup_id').val('');
                $('#approver_sequence').val('1');
                $('#approver_rows').empty();
                $('#add_approver_row').prop('disabled', false).removeClass('d-none');
                $('#cancel_user_approver_edit').addClass('d-none');
                $('#save_user_approver').text('Save Approval Chain');
                addApproverRow();
            }

            addApproverRow();

            $('#add_approver_row').on('click', function() {
                addApproverRow();
            });

            $('#approver_rows').on('click', '.remove-approver-row', function() {
                $(this).closest('.approver-row').remove();
                renumberApproverRows();
                if (!$('#approver_rows .approver-row').length) addApproverRow();
            });

            $('#user_approver_form').on('submit', function(event) {
                event.preventDefault();
                const saveButton = $('#save_user_approver').prop('disabled', true);
                $.ajax({
                    url: "{{ route('save_user_approver') }}",
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        approversTable.ajax.reload(null, false);
                        resetApproverForm();
                        Swal.fire('Saved', response.text, 'success');
                    },
                    error: function(xhr) {
                        const message = xhr.responseJSON?.message || 'Could not save the approver assignment.';
                        Swal.fire('Unable to save', message, 'error');
                    },
                    complete: function() {
                        saveButton.prop('disabled', false);
                    }
                });
            });

            $('#cancel_user_approver_edit').on('click', function() {
                resetApproverForm();
            });

            $('#user_approvers_table').on('click', '.edit-user-approver', function() {
                const button = $(this);
                $('#approver_rows').empty();
                $('#lookup_id').val(button.data('id'));
                $('#requestor_id').val(button.data('requestor'));
                $('#approver_sequence').val(button.data('sequence'));
                $('#approver_status').val(String(button.data('status')));
                addApproverRow(button.data('approver'));
                $('#add_approver_row').prop('disabled', true).addClass('d-none');
                $('#save_user_approver').text('Update Approver');
                $('#cancel_user_approver_edit').removeClass('d-none');
                document.getElementById('user_approver_form').scrollIntoView({ behavior: 'smooth', block: 'center' });
            });

            // Global search box
            $('#filter_search').on('keyup', function() {
                table.search(this.value).draw();
            });

            // Status column filter (index 12 = 'status')
            $('#filter_status').on('change', function() {
                var val = this.value;
                if (val === '') {
                    table.column(6).search('').draw();
                } else {
                    table.column(6).search('^' + val + '$', true, false).draw();
                }
            });

            $('#filter_branch').on('change', function() {
                var val = this.value;
                if (val === '') {
                    table.column(4).search('').draw();
                } else {
                    table.column(4).search('^' + val + '$', true, false).draw();
                }
            });

            $('#filter_positions').on('change', function() {
                var val = this.value;
                if (val === '') {
                    table.column(5).search('').draw();
                } else {
                    table.column(5).search('^' + val + '$', true, false).draw();
                }
            });

            // Date range filter (custom search function)

            $('#filter_date_from, #filter_date_to').on('change', function() {
                table.draw();
            });
        });

        $(document).on('click', '.btn_update', function() {
            $('#update_user_modal').modal('show')
            let id = $(this).data('id');
            let name = $(this).data('name');
            let email = $(this).data('email');
            let password = $(this).data('password');
            let branch = $(this).data('branch');
            let position = $(this).data('position');
            let status = $(this).data('status');


            $('#userId').val(id);
            $('#updateUserName').val(name);
            $('#updateUserEmail').val(email);
            $('#updateUserPassword').val(password);
            $('#updateUserBranch').val(branch);
            $('#updateUserPosition').val(position);
            $('#updateUserStatus').val(status);
        });

        $('#saveUpdateUser').on('click', function() {
            var updateFormData = $('#updateUserForm').serializeArray();
            $('#update_user_modal').modal('hide');
            Swal.fire({
                title: "Update User",
                text: "Are you sure you want to update this user?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                width: '500px',
                padding: '2rem',
                customClass: {
                    confirmButton: 'btn btn-dark btn-sm px-4',
                    cancelButton: 'btn btn-outline-dark btn-sm px-4',
                    actions: 'gap-2',
                    title: 'fs-4',
                    htmlContainer: 'fs-6'
                },
                buttonsStyling: false,
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('updateUserDetails') }}",
                        type: 'POST',
                        data: updateFormData,
                        success: function(rs) {
                            Swal.fire({
                                title: "Success!",
                                text: "User updated successfully",
                                icon: "success",
                                confirmButtonText: "OK",
                                width: '400px',
                                padding: '2rem',
                                customClass: {
                                    confirmButton: 'btn btn-dark btn-sm px-4',
                                    title: 'fs-4',
                                    htmlContainer: 'fs-6'
                                },
                                buttonsStyling: false,
                            });

                        }
                    })
                }
            });
        });


        $(document).on('click', '#saveUser', function() {
            // alert();
            var formData = $('#addUserForm').serializeArray();
            $('#add_user_modal').modal('hide');
            Swal.fire({
                title: "Add user",
                text: "Are you sure you want to add this user?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                width: '500px',
                padding: '2rem',
                customClass: {
                    confirmButton: 'btn btn-dark btn-sm px-4',
                    cancelButton: 'btn btn-outline-dark btn-sm px-4',
                    actions: 'gap-2',
                    title: 'fs-4',
                    htmlContainer: 'fs-6'
                },
                buttonsStyling: false,
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Creating User...',
                        text: 'Please wait while the user account is being created.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        width: '500px',
                        padding: '2rem',
                        customClass: {
                            title: 'fs-4',
                        },
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.ajax({
                        url: "{{ route('addUserFormdata') }}",
                        type: 'POST',
                        data: formData,
                        success: function(rs) {
                            Swal.close();
                            Swal.fire({
                                title: "Success!",
                                text: "User added successfully",
                                icon: "success",
                                confirmButtonText: "OK",
                                width: '400px',
                                padding: '2rem',
                                customClass: {
                                    confirmButton: 'btn btn-dark btn-sm px-4',
                                    title: 'fs-4',
                                    htmlContainer: 'fs-6'
                                },
                                buttonsStyling: false,
                            });

                        }
                    })
                }
            });
            // return;
        })
    </script>

@endsection
