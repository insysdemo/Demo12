@extends('layouts.app')

@section('title', 'Role Create')

@section('style')

@endsection

@section('content')


    <div class="container mt-4">
    </div>

    @if (count($errors) > 0)
        <div class="alert alert-danger">

            <strong>Whoops!</strong> There were some problems with your input.<br><br>

            <ul>

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif


    <div class="container mt-4">

        <div class="row mb-3">
            <div class="col-lg-12 d-flex justify-content-between align-items-center">
                <h2>Edit Role</h2>
                <a class="btn btn-primary" href="{{ route('roles.index') }}">Back</a>
            </div>
        </div>

        @if (count($errors) > 0)
            <div class="alert alert-danger">
                <strong>Whoops!</strong> There were some problems with your input.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('roles.store') }}">
            @csrf

            <div class="card shadow-sm">

                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Create Role</h5>
                </div>

                <div class="card-body">

                    <div class="row">

                        <!-- Name -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><strong>Name</strong></label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><strong>Description</strong></label>
                                <input type="text" name="description" class="form-control">
                            </div>
                        </div>

                        <!-- Permissions -->
                        <div class="col-md-12 mt-3">
                            <div class="form-group">
                                <label><strong>Permissions</strong></label>

                                <div class="border p-3 rounded" style="max-height: 200px; overflow-y: auto;">

                                    @foreach ($permission as $value)
                                        <div class="form-check">

                                            <input class="form-check-input" type="checkbox" name="permission[]"
                                                value="{{ $value->id }}" id="perm{{ $value->id }}">

                                            <label class="form-check-label" for="perm{{ $value->id }}">
                                                {{ $value->name }}
                                            </label>

                                        </div>
                                    @endforeach

                                </div>

                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="col-md-12 text-center mt-3">
                            <button type="submit" class="btn btn-success px-4">
                                Submit
                            </button>
                        </div>

                    </div>

                </div>
            </div>

        </form>

    </div>

@endsection

@section('script')
    <script></script>
@endsection
