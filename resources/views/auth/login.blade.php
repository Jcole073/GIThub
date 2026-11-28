<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/reglog.css') }}">
    <title>Login - GIThub</title>
</head>
<body>
    <h1 class="text-center top">Login</h1>

    <form class="auth-card" action="{{ route('login') }}" method="post">
        @csrf

        {{-- Message de statut (ex. après une réinitialisation de mot de passe) --}}
        @if (session('status'))
            <div class="alert alert-success mb-0">{{ session('status') }}</div>
        @endif

        <div>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="form-control @error('email') is-invalid @enderror" placeholder="Enter your email">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required autocomplete="current-password"
                   class="form-control @error('password') is-invalid @enderror" placeholder="Enter your password">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-check">
            <input type="checkbox" name="remember" id="remember" class="form-check-input">
            <label for="remember" class="form-check-label">Remember me</label>
        </div>

        <button type="submit" class="btn btn-gith">Log in</button>

        <p class="text-center mb-0">No account yet? <a href="{{ route('register') }}">Register</a></p>
    </form>
</body>
</html>