@extends('layouts.app')

@section('title', 'Role Create')

@section('style')

@endsection

@section('content')
    <div class="container mt-5">

        <h3>Roles List</h3>

        <table class="table table-bordered" id="roles-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>

    </div>
@endsection

@section('script')
    <script>
        let deleteUrl = "{{ route('roles.destroy', ':id') }}";

        $(function() {
            $('#roles-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('roles.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'name',
                        name: 'name'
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

        $(document).on('click', '.delete-role', function() {

            let id = $(this).data('id');

            let url = deleteUrl.replace(':id', id);

            if (confirm('Are you sure you want to delete this role?')) {

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        _method: 'DELETE'
                    },
                    success: function(response) {
                        alert('Role deleted successfully');
                        $('#roles-table').DataTable().ajax.reload();
                    },
                    error: function() {
                        alert('Delete failed');
                    }
                });

            }

        });
    </script>
@endsection
