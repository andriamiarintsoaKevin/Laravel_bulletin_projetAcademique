@extends('layouts.test')

@section('template_title')
    {{ __('Bulletins') }}
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <form action="/recherche-bulletin" method="GET" class="d-flex me-3 justify-content-between">
                            <div class="d-flex">
                                <i class="fa fa-calendar-day" style="margin: 10px"></i>
                                <input type="date" name="search" class="form-control form-control-sm me-2"
                                    placeholder="{{ __('Rechercher un bulletin') }}">
                            </div>
                            <div class="d-flex">
                                <i class="fa fa-calendar-check" style="margin: 10px"></i>
                                <input type="date" name="search2" class="form-control form-control-sm me-2"
                                    placeholder="{{ __('Rechercher un bulletin') }}">
                            </div>
                            <button type="submit" class="btn btn-dark btn-sm">
                                {{ __('Rechercher') }}
                            </button>
                        </form>
                        <div>
                            <a href="{{ route('bulletins.create') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-plus"></i> {{ __('Créer un nouveau') }}
                            </a>
                        </div>
                    </div>
                </div>

                @if ($message = Session::get('success'))
                    <div class="alert alert-success m-4 animate__animated animate__fadeInDown">
                        <p class="mb-0"><i class="fas fa-check-circle"></i> {{ $message }}</p>
                    </div>
                @endif

                <div class="card-body bg-light">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th>No</th>
                                    <th><i class="fas fa-calendar-alt"></i> {{ __('Date du Bulletin') }}</th>
                                    <th><i class="fas fa-layer-group"></i> {{ __('Semestres') }}</th>
                                    <th><i class="fas fa-calendar"></i> {{ __('Années') }}</th>
                                    <th><i class="fas fa-user-graduate"></i> {{ __('Étudiants') }}</th>
                                    <th class="text-center"><i class="fas fa-cogs"></i> {{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bulletins as $bulletin)
                                    <tr>
                                        <td>{{ ++$i }}</td>
                                        <td>{{ $bulletin->date_bulletin }}</td>
                                        <td>{{ $bulletin->semmestre->semmestre }}</td>
                                        <td>{{ $bulletin->annee->annees_Scolaire }}</td>
                                        <td>{{ $bulletin->etudiant->nom }} {{ $bulletin->etudiant->prenom }}</td>
                                        <td>
                                            <a class="btn btn-sm btn-primary"
                                                href="{{ route('bulletins.show', $bulletin->id) }}">
                                                <i class="fa fa-fw fa-eye"></i> {{ __('Voir PDF') }}
                                            </a>
                                            <form action="{{ route('bulletins.destroy', $bulletin->id) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('{{ __('Etes vous sur de vouloir supprimer?') }}')">
                                                    <i class="fa fa-fw fa-trash"></i> {{ __('Delete') }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-between align-items-center">
                    <span class="text-muted">
                        {{ __('Affichage de') }} {{ $bulletins->firstItem() }} {{ __('à') }}
                        {{ $bulletins->lastItem() }}
                        {{ __('sur') }} {{ $bulletins->total() }} {{ __('entrées') }}
                    </span>
                    {!! $bulletins->links('vendor.pagination.bootstrap-4') !!}
                </div>
            </div>

        </div>
    </div>
    </div>
@endsection
