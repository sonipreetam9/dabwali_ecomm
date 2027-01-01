<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - {{ $company['name'] }}</title>
    <link rel="icon" type="image/png" href="{{ asset($company['logo']) }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/admin.css') }}">
</head>
<body class="adm-login-page">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100 py-4">
            <div class="col-md-6 col-lg-5 col-xl-4">
                <div class="adm-login-card">
                    <div class="text-center mb-4">
                        <img src="{{ asset($company['logo']) }}" alt="{{ $company['name'] }}" class="img-fluid mb-3" style="max-height: 76px;">
                        <h4 class="fw-bold mb-1">{{ $company['name'] }}</h4>
                        <p class="text-muted small mb-0">{{ $company['tagline'] }} &bull; Admin Panel</p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
                    @endif
                    @if(session('success'))
                        <div class="alert alert-success py-2 small">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('admin.login.submit') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Admin Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" value="{{ old('email', 'admin@example.com') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" id="admLoginPass" class="form-control @error('password') is-invalid @enderror" placeholder="Enter password" required>
                                <button class="btn btn-outline-secondary js-toggle-password" type="button" data-target="#admLoginPass">
                                    <i class="bi bi-eye"></i>
                                </button>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="admRemember">
                                <label class="form-check-label small" for="admRemember">Remember me</label>
                            </div>
                            <a href="{{ route('home') }}" class="small text-success text-decoration-none">Back to Store</a>
                        </div>

                        <button type="submit" class="btn adm-btn-primary w-100 py-2 fw-semibold">
                            <i class="bi bi-shield-lock me-1"></i> Sign In to Admin Panel
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/admin/js/admin.js') }}"></script>
</body>
</html>
