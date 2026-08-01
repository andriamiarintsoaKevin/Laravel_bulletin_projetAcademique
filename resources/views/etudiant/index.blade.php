@extends('layouts.test')

@section('template_title')
    {{ __('Étudiants') }}
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fa fa-user-graduate"></i> {{ __('Liste des Étudiants') }}
                        </h5>
                        <div class="d-flex">
                            <form action="/recherche-etudiant" method="GET" class="d-flex me-3">
                                <input type="text" name="search" class="form-control form-control-sm me-2"
                                    placeholder="{{ __('Rechercher un étudiant') }}">
                                <button type="submit" class="btn btn-dark btn-sm">
                                    {{ __('Rechercher') }}
                                </button>
                            </form>
                            <a href="{{ route('etudiants.create') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-plus"></i> {{ __('Créer un nouveau') }}
                            </a>
                        </div>
                    </div>

                    @if ($message = Session::get('success'))
                        <div class="alert alert-success m-4">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <div class="card-body bg-white">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="bg-light">
                                    <tr>
                                        <th>No</th>
                                        <th><i class="fa fa-user"></i> {{ __('Nom') }}</th>
                                        <th><i class="fa fa-user"></i> {{ __('Prénom') }}</th>
                                        <th><i class="fa fa-school"></i> {{ __('Classe') }}</th>
                                        <th class="text-center"><i class="fa fa-cogs"></i> {{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($etudiants as $etudiant)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            <td>{{ $etudiant->nom }}</td>
                                            <td>{{ $etudiant->prenom }}</td>
                                            <td>{{ $etudiant->classees->classe }}</td>
                                            <td class="d-flex justify-content-center">

                                                <a class="btn btn-sm btn-success me-2"
                                                    href="{{ route('etudiants.edit', $etudiant->id) }}">
                                                    <i class="fa fa-fw fa-edit"></i> {{ __('Modifier') }}
                                                </a>
                                                <form action="{{ route('etudiants.destroy', $etudiant->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="event.preventDefault(); confirm('{{ __('Êtes-vous sûr de vouloir supprimer ?') }}') ? this.closest('form').submit() : false;">
                                                        <i class="fa fa-fw fa-trash"></i> {{ __('Supprimer') }}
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
                            {{ __('Affichage de') }} {{ $etudiants->firstItem() }} {{ __('à') }}
                            {{ $etudiants->lastItem() }}
                            {{ __('sur') }} {{ $etudiants->total() }} {{ __('entrées') }}
                        </span>
                        {!! $etudiants->links('vendor.pagination.bootstrap-4') !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
