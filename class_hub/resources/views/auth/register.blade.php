<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register Yourself Here - ClassHub</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Merriweather+Sans:wght@600;700&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/form.css">
</head>

<body>

<div class="login-container">
    <div class="login-card">

        <h3 class="text-center login-title mb-2">Welcome Back!</h3>
        <p class="text-center small-text mb-3">Log in to access your classmates, updates & dashboard.</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf
              <!-- Name Field -->
            <x-input-field 
                 type="text"
                 name="name"
                 label="Name"
                 placeholder="Enter your name"
                 icon="fa-solid fa-user"
            />

            <!-- Email Field -->
            <x-input-field 
                 type="email"
                 name="email"
                 label="Email Address"
                 placeholder="Enter your email"
                 icon="fa-solid fa-envelope"
            />

            <!-- Password Field -->
            <x-input-field 
                 type="password"
                 name="password"
                 label="Password"
                 placeholder="Enter your password"
                 icon="fa-solid fa-lock"
            />
            
            <!--Confirm Password Field -->
            <x-input-field 
                 type="password"
                 name="password_confirmation"
                 label="Confirm Password"
                 placeholder="Confirm your password"
                 icon="fa-solid fa-lock"
            />

               <!-- Role -->
            <div class="form-check small-text">
                <input class="form-check-input" type="checkbox" name="is_cr" id="is_cr">
                <label class="form-check-label" for="is_cr">You are Class Representative(CR)? </label>
            </div>

            <!-- Terms and Conditions -->
            <div class="form-check small-text">
                <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                <label class="form-check-label" for="terms"> I agree to the terms and conditions </label>
            </div>

            <button type="submit" class="btn btn-login w-100 text-white">Register</button>
        </form>

        <div class="text-center mt-3 footer-link">
            <p class="text-muted small-text">Already have an account?
                <a href="{{ route('login') }}">Login</a>
            </p>
        </div>

    </div>
</div>

</body>
</html>
