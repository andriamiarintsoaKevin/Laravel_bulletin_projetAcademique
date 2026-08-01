
@extends('layouts.test')

@section('template_title')
    {{ __('Matières') }}
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fa fa-book"></i> {{ __('Liste des Matières') }}
                        </h5>
                        <div class="d-flex">
                            <form action="/recherche-matiere" method="GET" class="d-flex me-3">
                                <input type="text" name="search" class="form-control form-control-sm me-2"
                                    placeholder="{{ __('Rechercher une matière') }}">
                                <button type="submit" class="btn btn-dark btn-sm">
                                 {{ __('Rechercher') }}
                                </button>
                            </form>
                            <a href="{{ route('matieres.create') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-plus"></i> {{ __('Créer une nouvelle matière') }}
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
                                        <th><i class="fa fa-book"></i> {{ __('Matière') }}</th>
                                        <th><i class="fa fa-layer-group"></i> {{ __('Niveaux') }}</th>
                                        <th><i class="fa fa-balance-scale"></i> {{ __('Coefficient') }}</th>
                                        <th class="text-center"><i class="fa fa-cogs"></i> {{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($matieres as $matiere)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            <td>{{ $matiere->matiere }}</td>
                                            <td>{{ $matiere->niveaux }}</td>
                                            <td>{{ $matiere->coefficients->coefficient }}</td>
                                            <td class="d-flex justify-content-center">
                                                <a class="btn btn-sm btn-success me-2"
                                                    href="{{ route('matieres.edit', $matiere->id) }}">
                                                    <i class="fa fa-fw fa-edit"></i> {{ __('Modifier') }}
                                                </a>
                                                <form action="{{ route('matieres.destroy', $matiere->id) }}" method="POST">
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
                            {{ __('Affichage de') }} {{ $matieres->firstItem() }} {{ __('à') }} {{ $matieres->lastItem() }}
                            {{ __('sur') }} {{ $matieres->total() }} {{ __('entrées') }}
                        </span>
                        {!! $matieres->links('vendor.pagination.bootstrap-4') !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
