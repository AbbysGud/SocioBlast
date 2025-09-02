<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Page</title>

    <link href="{{ secure_asset('css/components.css') }}" rel="stylesheet">
    <link href="{{ secure_asset('css/content.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>
<body>
    <!-- Sidebar -->
    @include('components.sidebar')

    <!-- Navigation Bar -->
    @include('components.navbar')

    <!-- Main Content -->
    <div class="content-wrapper">
        <!-- Main Content Area -->
        <div class="main container m-4">
            <!-- Top Row (New Row Above) -->
            <div class="top-row">
                <div class="search-container">
                    <form action="{{ route('search.posts') }}" method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control w-auto" placeholder="Search posts..." aria-label="Search">
                        <button type="submit" class="btn btn-outline-dark">Search</button>
                    </form>
                </div>

                <!-- Dropdown Filter Column -->
                <div class="filter-container">
                    <form action="{{ route('filter.posts') }}" method="GET">
                        <select name="filter" class="form-select w-auto" onchange="this.form.submit()">
                            <option value="" disabled selected>Filter by</option>
                            <option value="today" {{ request('filter') == 'today' ? 'selected' : '' }}>Today</option>
                            <option value="this_week" {{ request('filter') == 'this_week' ? 'selected' : '' }}>This Week</option>
                            <option value="this_month" {{ request('filter') == 'this_month' ? 'selected' : '' }}>This Month</option>
                            <option value="this_year" {{ request('filter') == 'this_year' ? 'selected' : '' }}>This Year</option>
                        </select>
                    </form>
                </div>
            </div>
            <div class="row">
                <!-- Post Section -->
                @if(isset($posts) && $posts->count() > 0)
                    @foreach($posts as $post)
                        <div class="post-socio mb-4">
                            <div class="card border-light" style="border-radius: 25px !important">
                                <div class="card-body" style="padding: 25px !important;">
                                    <!-- Profile Section -->
                                    <div class="d-flex align-items-center">
                                        <!-- Main Profile Image -->
                                        <div class="profile-image">
                                            <img src="{{ auth()->user()->profile_picture
                                                    ? asset('storage/' . auth()->user()->profile_picture)
                                                    : secure_asset('images/default_profile.jpg') }}"
                                                    alt="Profile Image">

                                            <!-- Social Media Logo -->
                                            <div class="social-logo">
                                                <img src="{{ secure_asset('images/icons/socio_icon.png') }}" alt="Social Media Logo">
                                            </div>
                                        </div>
                                        <!-- User Info -->
                                        <div class="ms-3">
                                            <p class="mb-0"><strong>{{ auth()->user()->name
                                                ? auth()->user()->name
                                                : "Your Username Here" }}</strong></p>
                                            <p class="text-muted mb-0">{{ \Carbon\Carbon::parse($post->created_at)->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <p class="card-text mt-3 black">{{ $post->caption }}</p>
                                </div>
                            </div>
                            <div class="image-post">
                                <img src="{{ secure_asset('storage/' . $post->media_path) }}" alt="Preview">
                            </div>
                            {{-- <div class="card border-light" style="border-radius: 25px !important">
                                <div class="card-body" style="padding: 25px !important;">
                                    (button)
                                </div>
                            </div> --}}
                        </div>
                    @endforeach
                @else
                    <p>Please Search or Select a Filter First</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>
