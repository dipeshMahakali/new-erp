<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <div class="logo">
                @include("_partials.macros")
            </div>
            <span>Mahakali Erp</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            style="background: white;">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                {{-- <li class="nav-item">
                    <a class="nav-link active" href="#"> <i class="fas fa-plus-circle"></i></i>Select Company</a>
                </li> --}}
                <li class="nav-item dropdown me-1">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-user me-2"></i>User
                        </a>
                        <ul class="dropdown-menu">
                            @can('user.list')
                                <li><a class="dropdown-item" href="{{ route('users.index') }}"><i class="fa-solid fa-users me-2"></i>User List</a></li>
                            @endcan
                        </ul>
                </li>
                @canany(['role.list'])
                    <li class="nav-item dropdown me-1">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-cogs me-2"></i>Setup
                        </a>
                        <ul class="dropdown-menu">
                            @can('role.list')
                                <li><a class="dropdown-item" href="{{ route('roles.index') }}"><i class="fas fa-users-cog me-2"></i>Roles & Permission</a></li>
                            @endcan
                        </ul>
                    </li>
                @endcanany
                <li class="my-auto">
                    <a class="btn btn-sm btn-danger d-flex" id="logout_btn" href="{{ route("logout") }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <small class="align-middle fw-bold">Logout</small>
                            <i class="icon-base ti tabler-login icon-14px ms-2"></i>
                        </a>
                </li>
                <form method="POST" id="logout-form" action="{{ route("logout") }}">
                    @csrf
                </form>

            </ul>
        </div>
    </div>
</nav>