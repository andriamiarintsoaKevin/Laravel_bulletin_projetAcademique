@extends('layouts.test')

@section('template_title')
    {{ __('Tableau de Bord') }}
@endsection

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="container-fluid py-4">
        <!-- Statistiques principales -->
        <div class="row text-center mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title text-primary">
                            <i class="fas fa-user-graduate"></i> {{ __('Étudiants') }}
                        </h5>
                        <h2 class="card-text fw-bold">{{ $etudiant }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title text-success">
                            <i class="fas fa-school"></i> {{ __('Classes') }}
                        </h5>
                        <h2 class="card-text fw-bold">{{ $nbrclasse }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title text-danger">
                            <i class="fas fa-book"></i> {{ __('Matières') }}
                        </h5>
                        <h2 class="card-text fw-bold">{{ $nbrMat }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title text-info">
                            <i class="fas fa-users"></i> {{ __('Utilisateurs') }}
                        </h5>
                        <h2 class="card-text fw-bold">{{ $utilisateur }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="row">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-chart-bar"></i> {{ __('Étudiants par Classe') }}
                        </h6>
                    </div>
                    <div class="card-body">
                        <canvas id="studentsChart" width="auto" height="100"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-chart-pie"></i> {{ __('Matières par Coefficient') }}
                        </h6>
                    </div>
                    <div class="card-body">
                        <canvas id="coefficientsChart" width="auto" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="table-responsive">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0" style="text-align: center">
                        {{ __('Bulletin recemment Ajouter') }}
                    </h6>
                </div>
                <table class="table table-bordered table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th><i class="fas fa-calendar-alt"></i> {{ __('Date du Bulletin') }}</th>
                            <th><i class="fas fa-layer-group"></i> {{ __('Semestres') }}</th>
                            <th><i class="fas fa-calendar"></i> {{ __('Années') }}</th>
                            <th><i class="fas fa-user-graduate"></i> {{ __('Étudiants') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bulletins as $bulletin)
                            <tr>

                                {{-- @dd($bulletins->date_bulletin) --}}
                                <td>{{ $bulletin->date_bulletin }}</td>
                                <td>{{ $bulletin->semmestre->semmestre }}</td>
                                <td>{{ $bulletin->annee->annees_Scolaire }}</td>
                                <td>{{ $bulletin->etudiant->nom }} {{ $bulletin->etudiant->prenom }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>



    </div>

    <script>
        // Graphique : Étudiants par Classe
        var ctx1 = document.getElementById('studentsChart').getContext('2d');
        var studentsChart = new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [{
                    label: '{{ __('Étudiants par Classe') }}',
                    data: <?php echo json_encode($prices); ?>,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Graphique : Matières par Coefficient
        var ctx2 = document.getElementById('coefficientsChart').getContext('2d');
        var coefficientsChart = new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($coefLabels); ?>,
                datasets: [{
                    label: '{{ __('Matières par Coefficient') }}',
                    data: <?php echo json_encode($coefCounts); ?>,
                    backgroundColor: 'rgba(153, 102, 255, 0.2)',
                    borderColor: 'rgba(153, 102, 255, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endsection
