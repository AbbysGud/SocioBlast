<!-- Sidebar -->
<div class="sidebar d-flex flex-column flex-shrink-0 p-3">
    <a href="{{ route('create') }}" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-decoration-none">
        <img src="{{ asset('images/socio_blast.png') }}" alt="Logo Socio Blast" class="logo">
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="{{ route('create') }}" class="nav-custom" aria-current="page">
                <img src="{{ asset('images/icons/Selected_Create.png') }}" alt="Create">
                <Span>Create</Span>
            </a>
        </li>
        {{-- <li class="nav-item">
            <a href="{{ route('home') }}" class="nav-link {{ request()->is('home') ? 'active' : '' }}">
                <img src="{{ asset('images/icons/Home.png') }}" alt="Home Icon">
                Home
            </a>
        </li> --}}
        <li class="nav-item">
            <a href="{{ route('post') }}" class="nav-link {{ request()->is('post') || request()->is('search/posts') || request()->is('filter/posts') ? 'active' : '' }}">
                <img src="{{ asset('images/icons/Post.png') }}" alt="Post Icon">
                Post
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('calendar') }}" class="nav-link {{ request()->is('calendar') ? 'active' : '' }}">
                <img src="{{ asset('images/icons/Calendar.png') }}" alt="Calendar Icon">
                Calendar
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('analytics') }}" class="nav-link {{ request()->is('analytics') ? 'active' : '' }}">
                <img src="{{ asset('images/icons/Analytics.png') }}" alt="Analytics Icon">
                Analytics
            </a>
        </li>
    </ul>
</div>
