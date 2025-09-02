<!-- Navigation Bar -->
<nav class="navbar bg-white">
    <div class="container-fluid">
        <ul class="navbar-nav d-flex flex-row ml-auto">
            {{-- <li class="nav-item">
                <a class="nav-link" href="#">
                    <img src="{{ asset('images/icons/Notification.png') }}" alt="Notifications">
                </a>
            </li> --}}
            <li class="nav-item dropdown">
                <a class="nav-link image" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ auth()->user()->profile_picture
                            ? asset('storage/' . auth()->user()->profile_picture)
                            : secure_asset('images/default_profile.jpg') }}"
                        alt="Profile" style="border-radius: 50%;">
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="{{ route('profile') }}">Profile</a></li>
                    {{-- <li><a class="dropdown-item" href="#">Settings</a></li> --}}
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="dropdown-item">Logout</button>
                    </form>
                </ul>
            </li>
        </ul>
    </div>
</nav>
