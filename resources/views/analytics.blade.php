<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics Page</title>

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
            <div class="top-row">
                <div class="post-container">
                    <div class="row">
                        @foreach($insights['data'] as $insight)
                            <div class="col-md-4 mb-4">
                                <div class="card graph-card h-100">
                                    <img src="{{ secure_asset('images/graph_placeholder.png') }}" class="card-img-top" alt="Insight Image">
                                    <div class="card-body d-flex flex-column" style="padding: 0 25px 25px 25px">
                                        <h5 class="card-title">{{ $insight['title'] ?? 'Insight' }}</h5>
                                        <p class="card-text" style="text-align: justify;">
                                            {{ $insight['description'] ?? 'No description available.' }}
                                        </p>
                                        <div class="mt-auto">
                                            Total Value: <strong>{{ $insight['total_value']['value'] ?? 'N/A' }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>
