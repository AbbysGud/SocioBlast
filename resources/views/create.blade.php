<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Page</title>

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
            <!-- Top Row -->
            <div class="top-row">
                <!-- Dropdown for Social Media Icons -->
                <div class="nav-item dropdown">
                    <a class="nav-link image" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="social-media-container">
                            <img src="{{ secure_asset('images/icons/Dropdown.png') }}" alt="Dropdown Icon">
                        </div>
                    </a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <div class="dropdown-item" data-bs-toggle="modal" data-bs-target="#addAccountModal">
                            <span style="cursor: pointer;">Add Account</span>
                        </div>
                    </div>
                </div>

                <!-- Profile Section -->
                <div class="social-media-container-profile">
                    @if (auth()->user()->account_id != null)
                        <div class="linked-container">
                            <!-- Main Profile Image -->
                            <div class="profile-image">
                                <img src="{{ auth()->user()->profile_picture
                                        ? asset('storage/' . auth()->user()->profile_picture)
                                        : secure_asset('images/default_profile.jpg') }}"
                                    alt="Profile Image">

                                <!-- Checklist Image (top right) -->
                                <div class="checklist">
                                    <img src="{{ secure_asset('images/icons/Check.png') }}" alt="Checklist">
                                </div>

                                <!-- Social Media Logo (bottom left) -->
                                <div class="social-logo">
                                    <img src="{{ secure_asset('images/icons/Instagram.png') }}" alt="Social Media Logo">
                                </div>
                            </div>
                        </div>
                    @endif
                    @if (auth()->user()->pages_id != null)
                        <div class="linked-container">
                            <!-- Main Profile Image -->
                            <div class="profile-image">
                                <img src="{{ auth()->user()->profile_picture
                                        ? asset('storage/' . auth()->user()->profile_picture)
                                        : secure_asset('images/default_profile.jpg') }}"
                                    alt="Profile Image">

                                <!-- Checklist Image (top right) -->
                                <div class="checklist">
                                    <img src="{{ secure_asset('images/icons/Check.png') }}" alt="Checklist">
                                </div>

                                <!-- Social Media Logo (bottom left) -->
                                <div class="social-logo">
                                    <img src="{{ secure_asset('images/icons/Facebook.png') }}" alt="Social Media Logo">
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @elseif(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="social-post-container">
                <!-- Social Media Logo Section -->
                <div class="social-media-container">
                    @if (auth()->user()->account_id != null)
                        <img src="{{ secure_asset('images/icons/Instagram.png') }}" alt="Instagram Logo">
                    @endif
                    @if (auth()->user()->pages_id != null)
                        <img src="{{ secure_asset('images/icons/Facebook.png') }}" alt="Facebook Logo">
                    @endif
                </div>

                <!-- Post Section -->
                <div class="post-container">
                    <form method="POST" action="{{ route('create.post') }}" enctype="multipart/form-data">
                        @csrf
                        <!-- Caption Input -->
                        <div class="mb-3">
                            <textarea id="caption" name="caption" class="form-control" rows="4" placeholder="Write something for a post..."></textarea>
                        </div>

                        <!-- Media Upload (Drag and Drop or File Input) -->
                        <div class="row">
                            <div class="col-6">
                                <div class="media-upload" id="media-upload">
                                    <span>Drag and drop media here or click to select a file</span>
                                    <input type="file" name="media" id="media" class="form-control">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="image-preview-container" id="image-preview-container">
                                    <span>Upload Preview</span>
                                    <img id="image-preview" src="" alt="Preview">
                                </div>
                            </div>
                        </div>


                        <!-- Submit Button -->
                        <div class="mt-3">
                            <button type="submit" class="btn btn-custom w-100">Post</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Account Modal -->
    <div class="modal fade" id="addAccountModal" tabindex="-1" aria-labelledby="addAccountModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addAccountModalLabel">Connect Social Media Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Select a platform to connect:</p>
                    <div class="d-flex flex-column gap-2">
                        <!-- Instagram Binding -->
                        <a href="{{ route('instagram.oauth') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-between">
                            <img src="{{ secure_asset('images/icons/Instagram.png') }}" alt="Instagram Logo" class="me-2">
                            Connect Instagram
                        </a>
                        <!-- Facebook Binding -->
                        <a href="{{ route('facebook.oauth') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-between">
                            <img src="{{ secure_asset('images/icons/Facebook.png') }}" alt="Facebook Logo" class="me-2">
                            Connect Facebook
                        </a>
                        <!-- Threads (In Development) -->
                        <button class="btn btn-outline-secondary d-flex align-items-center justify-content-between" disabled>
                            <img src="{{ secure_asset('images/icons/Threads.png') }}" alt="Threads Logo" class="me-2">
                            Connect Threads (IN DEVELOPMENT)
                        </button>
                        <!-- WhatsApp (In Development) -->
                        <button class="btn btn-outline-secondary d-flex align-items-center justify-content-between" disabled>
                            <img src="{{ secure_asset('images/icons/Whatsapp.png') }}" alt="Whatsapp Logo" class="me-2">
                            Connect Whatsapp (IN DEVELOPMENT)
                        </button>
                        <!-- TikTok (In Development) -->
                        <button class="btn btn-outline-secondary d-flex align-items-center justify-content-between" disabled>
                            <img src="{{ secure_asset('images/icons/TikTok.png') }}" alt="TikTok Logo" class="me-2">
                            Connect TikTok (IN DEVELOPMENT)
                        </button>
                        <!-- Twitter (In Development) -->
                        <button class="btn btn-outline-secondary d-flex align-items-center justify-content-between" disabled>
                            <img src="{{ secure_asset('images/icons/Twitter.png') }}" alt="Twitter Logo" class="me-2">
                            Connect Twitter (IN DEVELOPMENT)
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

    <script>
        // Drag and Drop media upload functionality
        const mediaUpload = document.getElementById('media-upload');
        const mediaInput = document.getElementById('media');
        const imagePreviewContainer = document.getElementById('image-preview-container');
        const imagePreview = document.getElementById('image-preview');

        mediaUpload.addEventListener('click', function() {
            mediaInput.click();
        });

        mediaInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });

        mediaUpload.addEventListener('dragover', function(event) {
            event.preventDefault();
            mediaUpload.style.backgroundColor = '#f0f0f0';
        });

        mediaUpload.addEventListener('dragleave', function() {
            mediaUpload.style.backgroundColor = 'transparent';
        });

        mediaUpload.addEventListener('drop', function(event) {
            event.preventDefault();
            const fileInput = document.getElementById('media');
            fileInput.files = event.dataTransfer.files;
            mediaUpload.style.backgroundColor = 'transparent';

            // Read the dropped file
            const file = event.dataTransfer.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });

    </script>
</body>
</html>
