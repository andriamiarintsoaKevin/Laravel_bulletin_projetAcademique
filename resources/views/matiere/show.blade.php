
@extends('layouts.test')

@section('template_title')
    {{ $matiere->name ?? __('Afficher') . ' ' . __('Matière') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fa fa-book"></i> {{ __('Détails de la Matière') }}
                        </h5>
                        <a class="btn btn-light btn-sm" href="{{ route('matieres.index') }}">
                            <i class="fa fa-arrow-left"></i> {{ __('Retour') }}
                        </a>
                    </div>

                    <div class="card-body bg-white">
                        @if (count($matieres) > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="thead bg-light">
                                        <tr>
                                            <th><i class="fa fa-book"></i> {{ __('Matière') }}</th>
                                            <th><i class="fa fa-balance-scale"></i> {{ __('Coefficient') }}</th>
                                            <th class="text-center"><i class="fa fa-cogs"></i> {{ __('Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($matieres as $matiere)
                                            <tr>
                                                <td>{{ $matiere->matiere }}</td>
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
                        @else
                            <div class="alert alert-warning text-center" role="alert">
                                <i class="fa fa-exclamation-circle"></i> {{ __('Aucun résultat trouvé.') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection