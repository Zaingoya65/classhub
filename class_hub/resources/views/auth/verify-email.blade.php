<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify Your Email - ClassHub</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Merriweather+Sans:wght@600;700&family=Merriweather:wght@300;400;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/form.css') }}">
</head>

<body>

    <div class="login-container">
        <div class="login-card">

            <div class="text-center mb-4">
                <i class="fa-solid fa-envelope-circle-check" style="font-size: 4rem; color: #FF9800;"></i>
            </div>

            <h3 class="text-center login-title mb-2">Email Verification Required</h3>
            <p class="text-center small-text mb-4">Before proceeding, please check your email for a verification link.
                If you did not receive the email, click the button below to request another.</p>

            @if (session('message'))
                <div class="alert alert-info small-text">
                    {{ session('message') }}
                </div>
            @endif

            @if (session('resent'))
                <div class="alert alert-success small-text">
                    A fresh verification link has been sent to your email address.
                </div>
            @endif

            <div class="text-center mt-4">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn btn-login w-100 text-white mb-3">
                        <i class="fa-solid fa-paper-plane me-2"></i>Resend Verification Email
                    </button>
                </form>
            </div>

            <div class="text-center mt-3 footer-link">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-link text-muted small-text p-0">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </div>

</body>

</html>
