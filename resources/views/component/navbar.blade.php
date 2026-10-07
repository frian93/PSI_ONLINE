<style>
    .dropdown-menu-end[data-bs-popper] {
        right: 20px;
        left: auto;
    }
</style>
<nav id="topbar" class="navbar navbar-expand-md navbar-light bg-white border-bottom">
    <button id="toggle-btn" class="btn" title="Toggle sidebar">
        <i class="bi bi-list" style="font-size: 1.5rem;"></i>
    </button>

    <div class="ms-auto dropdown px-3">
        <img src="{{ asset('images/user_icon.webp') }}" alt="" class="rounded-circle dropdown-toggle" width="40" height="40"
            style="cursor: pointer;" data-bs-toggle="dropdown">

        <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item"
                    href="#"><b>{{ Auth::user()->name }}</b><br><small class="text-danger">{{ Auth::user()->positionName?->position_name }}</small><br></bt><small>{{ Auth::user()->email }}</small></b></a></li>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="dropdown-item d-flex align-items-center" type="submit">
                        Logout <i class="bi bi-door-open ms-2"></i>
                    </button>
                </form>
            </li>
        </ul>
    </div>
</nav>