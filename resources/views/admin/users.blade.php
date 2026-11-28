@extends('admin.template')
@section('content')
<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between mb-3 py-3">
            <h3>Data Users</h3>
            <header class="justify-content-end">
                <button class="btn btn-primary" id="btnAdd">Tambah User</button>
            </header>
        </div>
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered" id="table_users">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Table rows will be populated by DataTables -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="userForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    <input type="hidden" id="id" name="id">
                    <div class="form-group mb-2">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="form-group mb-2">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="form-group mb-2">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password">
                    </div>
                    <div class="form-group mb-2">
                        <label for="phone">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" required>
                    </div>
                    <div class="form-group mb-2">
                        <label for="address">Address</label>
                        <textarea class="form-control" id="address" name="address" required></textarea>
                    </div>
                    <div class="form-group mb-2">
                        <label for="role">Role</label>
                        <select class="form-control" id="role" name="role" required>
                            <option value="">Select Role</option>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
@section('scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css"
    integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g=="
    crossorigin="anonymous" referrerpolicy="no-referrer">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
    integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    $(document).ready(function() {
        const userModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('userModal'));

        $('#table_users').DataTable({
            ajax: {
                url: '{{ route("list-users") }}',
                dataSrc: 'data',
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + API_TOKEN
                },
                error: function(xhr, error, thrown) {
                    toastr.error('Gagal memuat data. Silakan coba lagi.');
                }
            },
            columns: [
                {
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                { data: 'name' },
                { data: 'email' },
                { data: 'phone' },
                { data: 'address' },
                { data: 'role' },
                {
                    data: null,
                    render: function(data, type, row) {
                        return `
                            <button class="btn btn-sm btn-primary edit-user" data-id="${row.id}">Edit</button>
                            <button class="btn btn-sm btn-danger delete-user" data-id="${row.id}">Delete</button>
                        `;
                    }
                }
            ],
            initComplete: function(settings, json) {
                if (json && json.success === false && json.message) {
                    toastr.error(json.message);
                }
            }
        });

        $('#btnAdd').click(function() {
            $('#userForm')[0].reset();
            $('#id').val('');
            $('#password').prop('required', true);
            $('#userModalLabel').text('Tambah User');
            userModal.show();
        });

        $('#userForm').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            var userId = $('#id').val();
            var url = userId ? '{{ route("users.update", ":id") }}'.replace(':id', userId) : '{{ route("users.store") }}';
            var method = userId ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: method,
                data: formData,
                headers: {
                    'Authorization': 'Bearer ' + API_TOKEN
                },
                success: function(response) {
                    userModal.hide();
                    $('#table_users').DataTable().ajax.reload();
                    toastr.success(response.message);
                },
                error: function(xhr, status, error) {
                    toastr.error('Gagal menyimpan data. Silakan coba lagi.');
                }
            });
        });

        // edit user
        $('#table_users').on('click', '.edit-user', function() {
            var userId = $(this).data('id');
            $.ajax({
                url: '{{ route("users.show", ":id") }}'.replace(':id', userId),
                type: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + API_TOKEN
                },
                success: function(response) {
                    const user = response.data;
                    $('#userForm')[0].reset();
                    $('#userModalLabel').text('Edit User');
                    $('#id').val(user.id);
                    $('#name').val(user.name);
                    $('#email').val(user.email);
                    $('#password').val('').prop('required', false);
                    $('#phone').val(user.phone);
                    $('#address').val(user.address);
                    $('#role').val(user.role);
                    userModal.show();
                },
                error: function(xhr, status, error) {
                    toastr.error('Gagal mengambil data user. Silakan coba lagi.');
                }
            });
        });

        // delete user
        $('#table_users').on('click', '.delete-user', function() {
            var userId = $(this).data('id');
            if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
                $.ajax({
                    url: '{{ route("users.destroy", ":id") }}'.replace(':id', userId),
                    type: 'DELETE',
                    headers: {
                        'Authorization': 'Bearer ' + API_TOKEN
                    },
                    success: function(response) {
                        $('#table_users').DataTable().ajax.reload();
                        toastr.success(response.message);
                    },
                    error: function(xhr, status, error) {
                        toastr.error('Gagal menghapus data. Silakan coba lagi.');
                    }
                });
            }
        });
    });
</script>
@endsection