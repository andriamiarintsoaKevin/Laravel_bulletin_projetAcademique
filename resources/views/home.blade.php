<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="{{ asset('fonts/awesome/css/all.min.css') }}">
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-primary shadow-sm"
            style="background: linear-gradient(to right, #3498db, #8e44ad);">
            <div class="container">
                <a class="navbar-brand" href="#" style="color:white;">
                    College Laravel
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Authentication') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}"><i class="fas fa-user-plus"></i>
                                    {{ __('S\'inscrire') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown" style="display: flex;"><i class="fas fa-user fa-2x"
                                    style="margin: 3px; color:white;"></i>
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                    v-prestyle="color:white;" style="color:white;">
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown"
                                    style="background-color:red; color:white; ">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                        onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();"
                                        style="color:white;">
                                        {{ __('Déconnecter') }} <i class="fas fa-sign-out-alt"></i>
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>


        <main class="py-4">
            <div class="card-body" style="margin-left:6px;">
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif
                {{ __('Bienvenu à vous,') }} {{ Auth::user()->name }} {{ __('!') }}


            </div>
            <div style="display: flex;flex-direction: row;">

                <div class="row" style=" background-color:rgba(231, 231, 235, 0.62); height:553px;">
                    <div class="col-md-3 col-lg-2 sidebar d-md-block bg-light p-0">
                        <div class="p-3">
                            <div class="offcanvas-md offcanvas-start" tabindex="-1" id="sidebar">
                                <ul class="nav flex-column" style=" width:200px; font-size: 17px;">
                                    <li class="nav-item" style=" margin:7px;">
                                        <a href="{{ route('dashboard') }}" class="nav-link active"
                                            style="color:black; font-weight:bold;"><i class="fas fa-chart-line"></i>
                                            Tableau de bord</a>
                                    </li>
                                    <li class="nav-item" style=" margin:7px;">
                                        <a href="{{ route('semmestres.index') }}" class="nav-link "
                                            style="color:black; font-weight:bold;"><i class="fas fa-calendar-days"></i>
                                            {{ __('Semestres') }}</a>

                                    </li>
                                    <li class="nav-item" style=" margin:7px;">
                                        <a href="{{ route('annees.index') }}" class="nav-link "
                                            style="color:black; font-weight:bold;"><i class="fas fa-calendar-week"></i>
                                            {{ __('Année scolaire') }}</a>
                                    </li>
                                    <li class="nav-item" style=" margin:7px;">
                                        <a href="{{ route('classees.index') }}" class="nav-link "
                                            style="color:black; font-weight:bold;"><i class="fas fa-school"></i>
                                            {{ __('Classes') }}</a>

                                    </li>
                                    <li class="nav-item" style=" margin:7px;">
                                        <a href="{{ route('coefficients.index') }}" class="nav-link "
                                            style="color:black; font-weight:bold;"><i
                                                class="fas fa-balance-scale"></i> {{ __('Coefficients') }}</a>
                                    </li>
                                    <li class="nav-item" style=" margin:7px;">
                                        <a href="{{ route('matieres.index') }}" class="nav-link "
                                            style="color:black; font-weight:bold;"><i class="fas fa-book-open"></i>
                                            {{ __('Matières') }}</a>

                                    </li>
                                    <li class="nav-item" style=" margin:7px;">
                                        <a href="{{ route('etudiants.index') }}" class="nav-link "
                                            style="color:black; font-weight:bold;"><i
                                                class="fas fa-user-graduate"></i> {{ __('Etudiants') }}</a>
                                    </li>
                                    <li class="nav-item" style=" margin:7px;">
                                        <a href="#" class="nav-link " style="color:black; font-weight:bold;"><i
                                                class="fas fa-file"></i> {{ __('Bulletins') }}</a>
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div>

                </div>

                @yield('content')
            </div>

        </main>

    </div>
</body>
