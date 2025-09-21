<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Client Login</title>

    <!-- Vendor CSS Files -->
    <link href="{{ asset('admin/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">

    <style>
        :root {
            --primary-color: #C70039;
            --secondary-color: #FFC300;
        }

        .btn-custom {
            background-color: var(--primary-color);
            border: none;
            color: var(--secondary-color);
        }

        .btn-custom:hover {
            background-color: #a30030;
            color: var(--secondary-color);
        }

        .card {
            border: 2px solid var(--primary-color);
        }

        .custom-link {
            color: var(--primary-color);
            text-decoration: none;
        }

        .custom-link:hover {
            color: var(--secondary-color);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(199, 0, 57, 0.25);
        }

        h4 {
            color: var(--primary-color);
        }
    </style>
</head>

<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center min-vh-100 align-items-center">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="text-center mb-4">Connexion à El-Papiro</h4>

                        @if (session('status'))
                            <div class="alert alert-info">{{ session('status') }}</div>
                        @endif

                        <form method="POST" action="{{ route('client.login.submit') }}">
                            @csrf

                            <!-- Email ou numéro de téléphone -->
                            <div class="mb-3">
                                <label for="identifier" class="form-label">Email ou numéro de téléphone</label>
                                <input type="text" class="form-control @error('identifier') is-invalid @enderror"
                                    id="identifier" name="identifier" value="{{ old('identifier') }}" required
                                    autofocus>
                                @error('identifier')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                                <label class="form-check-label" for="remember_me">Se souvenir de moi</label>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('client.register') }}" class="custom-link">Créer un compte</a>
                                <button type="submit" class="btn btn-custom">Connexion</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('admin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
