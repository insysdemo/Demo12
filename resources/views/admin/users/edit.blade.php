@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

    <div class="container mt-4">

        <div class="row mb-3">
            <div class="col-lg-12 d-flex justify-content-between align-items-center">
                <h2>Edit User</h2>
                <a class="btn btn-primary" href="{{ route('users.index') }}">Back</a>
            </div>
        </div>

        <form method="POST" action="{{ route('users.update', $user->id) }}">
            @csrf
            @method('PUT')

            <div class="card shadow-sm">

                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Edit User</h5>
                </div>

                <div class="card-body">

                    <div class="row">

                        <!-- Name -->
                        <div class="col-md-4">
                            <label><strong>Name</strong></label>
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                        </div>

                        <!-- Email -->
                        <div class="col-md-4">
                            <label><strong>Email</strong></label>
                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                        </div>


                        <!-- Roles -->
                        <div class="col-md-12 mt-3">
                            <label><strong>Assign Role</strong></label>

                            <select name="roles[]" class="form-control select2">

                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}"
                                        {{ in_array($role->id, $userRoles) ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach

                            </select>

                        </div>

                        <!-- Submit -->
                        <div class="col-md-12 text-center mt-4">
                            <button type="submit" class="btn btn-success px-4">
                                Update User
                            </button>
                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>

@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "Select Roles",
                allowClear: true
            });
        });
    </script>
@endsection
