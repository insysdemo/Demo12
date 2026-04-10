@extends('layouts.app')

@section('title', 'User List')

@section('style')

@endsection

@section('content')
    <div class="container mt-5">

        <h3>Users List</h3>

        <table class="table table-bordered" id="users-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>

    </div>
@endsection

@section('script')
    <script>
        let deleteUrl = "{{ route('users.destroy', ':id') }}";

        $(function() {
            $('#users-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('users.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'role',
                        name: 'role',
                        orderable: false,
                        searchable: false
                    },

                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
        });

        $(document).on('click', '.delete-user', function() {

            let id = $(this).data('id');

            let url = deleteUrl.replace(':id', id);

            if (confirm('Are you sure you want to delete this user?')) {

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        _method: 'DELETE'
                    },
                    success: function(response) {
                        alert('User deleted successfully');
                        $('#users-table').DataTable().ajax.reload();
                    },
                    error: function() {
                        alert('Delete failed');
                    }
                });

            }

        });
    </script>
@endsection
