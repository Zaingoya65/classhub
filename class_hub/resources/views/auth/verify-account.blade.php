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
    <link rel="stylesheet" href="css/form.css">
</head>

<body>

    <div class="login-container">
        <div class="login-card">

            <div class="text-center mb-4">
                <i class="fa-solid fa-envelope-circle-check" style="font-size: 4rem; color: #4CAF50;"></i>
            </div>

            <h3 class="text-center login-title mb-2">Email Verification Required</h3>
            <p class="text-center small-text mb-4">We've sent a verification link to your email address. Please check
                your inbox and click the link to verify your account.</p>

            @if (session('success'))
                <div class="alert alert-success small-text">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('message'))
                <div class="alert alert-info small-text">
                    {{ session('message') }}
                </div>
            @endif

            <div class="text-center mt-4">
                <p class="text-muted small-text mb-3">Didn't receive the email?</p>
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn btn-login w-100 text-white">
                        <i class="fa-solid fa-paper-plane me-2"></i>Resend Verification Email
                    </button>
                </form>
            </div>

            <div class="text-center mt-4 footer-link">
                <p class="text-muted small-text">
                    <a href="{{ route('login') }}">Back to Login</a>
                </p>
            </div>

        </div>
    </div>

</body>

</html>
