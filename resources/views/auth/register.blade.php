
@extends('layouts.app')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<!-- Animation de fond -->
<style>
    body {
        margin: 0;
        padding: 0;
        overflow: hidden;
        background: rgb(53, 95, 131);
        font-family: 'Nunito', sans-serif;
        color: #ffffff;
    }

    .background {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        overflow: hidden;
    }

    .shape {
        position: absolute;
        width: 100px;
        height: 100px;
        background: rgba(0, 123, 255, 0.5);
        border-radius: 50%;
        animation: move 10s infinite ease-in-out;
    }

    .shape:nth-child(1) {
        top: 10%;
        left: 20%;
        animation-duration: 12s;
        background: rgba(255, 99, 132, 0.5);
    }

    .shape:nth-child(2) {
        top: 50%;
        left: 70%;
        animation-duration: 15s;
        background: rgba(54, 162, 235, 0.5);
    }

    .shape:nth-child(3) {
        top: 80%;
        left: 30%;
        animation-duration: 18s;
        background: rgba(255, 206, 86, 0.5);
    }

    .shape:nth-child(4) {
        top: 20%;
        left: 80%;
        animation-duration: 20s;
        background: rgba(75, 192, 192, 0.5);
    }

    @keyframes move {
        0% {
            transform: translateY(0) translateX(0);
        }
        50% {
            transform: translateY(-50px) translateX(50px);
        }
        100% {
            transform: translateY(0) translateX(0);
        }
    }

    .card {
        background: rgba(255, 255, 255, 0.9); /* Couleur blanche avec opacité */
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3); /* Ombre douce */
        border-radius: 15px; /* Coins arrondis */
        color: #333333;
    }

    .card-header {
        background: linear-gradient(to right, #007bff, #00d4ff); /* Dégradé bleu */
        color: white;
        font-weight: bold;
        text-align: center;
        font-size: 20px;
        padding: 15px;
        border-radius: 15px 15px 0 0;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .form-label {
        font-weight: bold;
        color: #333333;
    }

    .btn-primary {
        background: linear-gradient(to right, #007bff, #00d4ff);
        border: none;
        font-weight: bold;
        color: white;
        padding: 10px 20px;
        border-radius: 5px;
        transition: all 0.3s ease-in-out;
    }

    .btn-primary:hover {
        background: linear-gradient(to right, #00d4ff, #007bff);
        box-shadow: 0 4px 10px rgba(0, 123, 255, 0.5);
    }
</style>

<div class="background">
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user-plus"></i> {{ __('Créer un compte') }}
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end form-label">
                                <i class="fas fa-user"></i> {{ __('Nom complet') }}
                            </label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end form-label">
                                <i class="fas fa-envelope"></i> {{ __('Adresse e-mail') }}
                            </label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end form-label">
                                <i class="fas fa-lock"></i> {{ __('Mot de passe') }}
                            </label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end form-label">
                                <i class="fas fa-lock"></i> {{ __('Confirmer le mot de passe') }}
                            </label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-user-plus"></i> {{ __('S\'inscrire') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection