@extends('adminlte::auth.login')

@section('title', 'Connexion')

@section('auth_header')
    <div class="text-center">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width: 80px; height: auto;">
        <h3 class="mt-2"><strong>Finsabi</strong> - Espace membre</h3>
        <p class="text-muted">Connectez-vous pour accéder à votre compte</p>
    </div>
@endsection

@section('auth_body')
    @if(session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf

        {{-- Email --}}
        <div class="input-group mb-3">
            <input
                type="email"
                name="email"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="Adresse email"
                value="{{ old('email') }}"
                required
                autofocus
            >
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-envelope"></span>
                </div>
            </div>
            @error('email')
                <span class="invalid-feedback d-block"><strong>{{ $message }}</strong></span>
            @enderror
        </div>

        {{-- Password --}}
        <div class="input-group mb-3">
            <input
                type="password"
                name="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Mot de passe"
                required
            >
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock"></span>
                </div>
            </div>
            @error('password')
                <span class="invalid-feedback d-block"><strong>{{ $message }}</strong></span>
            @enderror
        </div>

        {{-- Remember Me --}}
        <div class="row mb-3">
            <div class="col-8">
                <div class="icheck-primary">
                    <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember">Se souvenir de moi</label>
                </div>
            </div>
            <div class="col-4">
                <button type="submit" class="btn btn-primary btn-block">Connexion</button>
            </div>
        </div>
    </form>
@endsection

@section('auth_footer')
    @if (Route::has('password.request'))
        <p class="mb-1">
            <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
        </p>
    @endif
    @if (Route::has('register'))
        <p class="mb-0">
            <a href="{{ route('register') }}" class="text-center">Créer un compte</a>
        </p>
    @endif
@endsection

@section('css')
<style>
    body.login-page {
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        background-size: cover;
        background-attachment: fixed;
    }

    .login-box {
        width: 500px;
        max-width: 90%;
    }

    .login-logo img {
        max-width: 100px;
    }

    .login-card-body {
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        background-color: #ffffffdd;
    }
</style>
@endsection
