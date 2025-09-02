<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Page</title>

    <link href="{{ secure_asset('css/components.css') }}" rel="stylesheet">
    <link href="{{ secure_asset('css/content.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body>
    <!-- Sidebar -->
    @include('components.sidebar')

    <!-- Navigation Bar -->
    @include('components.navbar')

    <!-- Main Content -->
    <div class="content-wrapper">
        <div class="main container m-4">
            <h2>PROFILE PAGE</h2>
            <!-- Profile Form -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @elseif (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <hr>

            <!-- Profile Picture Change Form -->
            <form action="{{ route('profile.picture.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <h4 class="mb-3">Profile Picture</h4>
                <div class="form-container mb-3">
                    <div>
                        <img src="{{ auth()->user()->profile_picture
                            ? asset('storage/' . auth()->user()->profile_picture)
                            : secure_asset('images/default_profile.jpg') }}" alt="Profile Picture" class="profile-picture">
                    </div>
                    <div>
                        <input type="file" name="profile_picture" class="form-control my-3" accept="image/*">
                        <button type="submit" class="btn btn-outline-success">Save Picture</button>
                    </div>
                </div>
            </form>

            <hr>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <h4 class="mb-3">Biodata</h4>

                <!-- Name -->
                <div class="mb-4">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ Auth::user()->name ? Auth::user()->name : '' }}" required autocomplete="one-time-code">
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ Auth::user()->email }}" disabled>
                </div>

                <!-- Password Change -->
                <div class="mb-4">
                    <label for="password" class="form-label">Change Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password" class="form-control" placeholder="Enter new password" autocomplete="new-password">
                        <button type="button" class="btn btn-outline-secondary" onclick="togglePasswordVisibility('password')">
                            <i class="bi bi-eye-slash" id="password-icon"></i>
                        </button>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <div class="input-group">
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirm new password" autocomplete="new-password">
                        <button type="button" class="btn btn-outline-secondary" onclick="togglePasswordVisibility('password_confirmation')">
                            <i class="bi bi-eye-slash" id="password_confirmation-icon"></i>
                        </button>
                    </div>
                </div>

                <!-- Hidden Fields for page_id and account_id -->
                <div class="mb-4">
                    <input type="hidden" name="pages_id" id="pages_id" value="{{ Auth::user()->pages_id }}">
                    <input type="hidden" name="account_id" id="account_id" value="{{ Auth::user()->account_id }}">
                </div>

                <!-- Button to Show Hidden Info -->
                <button type="button" class="btn btn-outline-info" onclick="toggleIds()">Show Account Info</button>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-outline-success">Save Changes</button>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS and Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.js"></script>

    <script>
        // Toggle password visibility
        function togglePasswordVisibility(id) {
            var passwordField = document.getElementById(id);
            var icon = document.getElementById(id + '-icon');
            if (passwordField.type === "password") {
                passwordField.type = "text";
                icon.classList.remove("bi-eye-slash");
                icon.classList.add("bi-eye");
            } else {
                passwordField.type = "password";
                icon.classList.remove("bi-eye");
                icon.classList.add("bi-eye-slash");
            }
        }

        function toggleIds() {
            const pageId = document.getElementById('pages_id');
            const accountId = document.getElementById('account_id');
            alert('Facebook Page ID: ' + pageId.value + '\nInstagram Account ID: ' + accountId.value);
        }
    </script>
</body>
</html>
