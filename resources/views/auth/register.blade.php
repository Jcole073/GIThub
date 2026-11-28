<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/reglog.css') }}">
    <title>Register - GIThub</title>
</head>
<body>
    <h1 class="text-center top">Register</h1>

    {{-- action : la vraie route d'inscription. @csrf UNE seule fois, dans le formulaire --}}
    <form class="auth-card" action="{{ route('register') }}" method="post" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus autocomplete="given-name"
                   class="form-control @error('name') is-invalid @enderror" placeholder="Enter your name">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="surname">Surname</label>
            <input type="text" name="surname" id="surname" value="{{ old('surname') }}" required autocomplete="family-name"
                   class="form-control @error('surname') is-invalid @enderror" placeholder="Enter your surname">
            @error('surname') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email"
                   class="form-control @error('email') is-invalid @enderror" placeholder="Enter your email">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="matricule">Matricule</label>
            <input type="text" name="matricule" id="matricule" value="{{ old('matricule') }}" required maxlength="8" autocomplete="off"
                   class="form-control @error('matricule') is-invalid @enderror">
            @error('matricule') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Plus de champ « Statut » : il est attribué par le serveur (défaut : user) --}}

        <div>
            <label for="photo">Photo</label>
            <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/webp"
                   class="form-control @error('photo') is-invalid @enderror">
            @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="telephone">Telephone</label>
            <input type="tel" name="telephone" id="telephone" value="{{ old('telephone') }}" autocomplete="tel"
                   class="form-control @error('telephone') is-invalid @enderror">
            @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="department">Department</label>
            <select name="department" id="department" required
                   class="form-control @error('department') is-invalid @enderror">
                <option value="">Select your department</option>
                <option value="GIT" {{ old('department') == 'GIT' ? 'selected' : '' }}>GIT</option>
            </select>
            @error('department') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Plus de champ caché email_verified_at : la vérification ne se décide jamais côté formulaire --}}

        <div>
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required autocomplete="new-password"
                   class="form-control @error('password') is-invalid @enderror" placeholder="Enter your password">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required autocomplete="new-password"
                   class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Confirm your password">
            @error('password_confirmation') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-gith">Register</button>

        <p class="text-center mb-0">Already registered? <a href="{{ route('login') }}">Log in</a></p>
    </form>
</body>
</html>