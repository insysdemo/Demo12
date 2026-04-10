<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">

        {{-- <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            Admin Panel
        </a> --}}

        {{-- <div>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-light">Dashboard</a>

            <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                @csrf
                <button class="btn btn-sm btn-danger">Logout</button>
            </form>

        </div> --}}
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container-fluid">

                <a class="navbar-brand" href="#">Admin Panel</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">

                    <ul class="navbar-nav ms-auto">

                        <!-- 👤 USERS -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-bs-toggle="dropdown">
                                Manage Users
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if (auth()->user()->hasPermission('view_user'))
                                    <li>
                                        <a class="dropdown-item" href="{{ route('users.index') }}">
                                            All Users
                                        </a>
                                    </li>
                                @endif

                                @if (auth()->user()->hasPermission('create_user'))
                                    <li>
                                        <a class="dropdown-item" href="{{ route('users.create') }}">
                                            Add User
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="roleDropdown" role="button"
                                data-bs-toggle="dropdown">
                                Manage Roles
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('roles.index') }}">All Roles</a></li>
                                <a class="dropdown-item" href="{{ route('roles.create') }}">
                                    Add Role
                                </a>

                            </ul>
                        </li>

                        <li class="nav-item">
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button class="btn btn-danger btn-sm ms-3">Logout</button>
                            </form>
                        </li>

                    </ul>

                </div>
            </div>
        </nav>
    </div>
</nav>
