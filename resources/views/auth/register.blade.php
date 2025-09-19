@extends('layouts.auth')

@section('title', 'Inscription')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 90vh;">
        <div class="col-md-10 col-lg-8">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="row g-0">
                    <!-- Côté gauche : illustration -->
                    <div class="col-md-5 d-none d-md-flex align-items-center justify-content-center" style="background: linear-gradient(180deg, #FFC107, #FFD54F);">
                        <div class="text-center p-4">
                            <div class="mb-3">
                                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                     alt="Register Icon" class="img-fluid" style="width:100px; animation: bounce 2s infinite;">
                            </div>
                            <h3 class="text-white fw-bold">Bienvenue !</h3>
                            <p class="text-white">Crée ton compte pour accéder à Scholaria</p>
                        </div>
                    </div>

                    <!-- Côté droit : formulaire -->
                    <div class="col-md-7 bg-primary text-white p-5">
                        <h4 class="mb-4 text-center fw-bold">Inscription</h4>
                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label">Nom</label>
                                <input id="name" type="text"
                                       class="form-control @error('name') is-invalid @enderror"
                                       name="name" value="{{ old('name') }}" required autofocus>
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Adresse e-mail</label>
                                <input id="email" type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input id="password" type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       name="password" required>
                                @error('password')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password-confirm" class="form-label">Confirmer le mot de passe</label>
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
                            </div>

                            <div class="d-grid gap-2 mb-3">
                                <button type="submit" class="btn btn-warning btn-lg fw-bold text-primary">
                                    S’inscrire
                                </button>
                            </div>

                            <div class="text-center">
                                <span class="text-white">Tu as déjà un compte ? </span>
                                <a href="{{ route('login') }}" class="btn btn-outline-warning fw-bold text-primary">
                                    Se connecter
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style scoped>
/* Même styles que pour le login */
body {
    background: linear-gradient(135deg, #1E3A8A, #3B82F6);
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
    40% { transform: translateY(-15px); }
    60% { transform: translateY(-7px); }
}

.card .form-control {
    border-radius: 0.5rem;
}

.card .btn {
    border-radius: 2rem;
    font-weight: 600;
    transition: all 0.3s;
}

.card .btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.card .form-label {
    color: #fff;
    font-weight: 500;
}

.invalid-feedback {
    color: #FFD700;
}

@media (max-width: 768px) {
    .card .col-md-5 {
        display: none;
    }
    .card .col-md-7 {
        border-radius: 1rem;
    }
}
</style>
@endsection
