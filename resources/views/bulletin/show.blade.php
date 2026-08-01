@extends('layouts.test')

@section('template_title')
    {{ $bulletin->name ?? __('Show') . ' ' . __('Bulletin') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white"
                        style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <h5 class="card-title mb-0">{{ __('Show') }} {{ __('Bulletin') }}</h5>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-light btn-sm" href="{{ route('bulletins.index') }}">
                                <i class="fas fa-arrow-left"></i> {{ __('Back') }}
                            </a>
                        </div>
                    </div>
                    <div class="card-body bg-white">
                        @if (count($bulletins) > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="thead-dark">
                                        <tr>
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
                                                <td>{{ $bulletin->date_bulletin }}</td>
                                                <td>{{ $bulletin->semmestre->semmestre }}</td>
                                                <td>{{ $bulletin->annee->annees_Scolaire }}</td>
                                                <td>{{ $bulletin->etudiant->nom }} {{ $bulletin->etudiant->prenom }}</td>
                                                <td>
                                                    <a class="btn btn-sm btn-primary"
                                                        href="{{ route('bulletins.show', $bulletin->id) }}">
                                                        <i class="fa fa-fw fa-eye"></i> {{ __('Voir PDF') }}
                                                    </a>
                                                    <form action="{{ route('bulletins.destroy', $bulletin->id) }}"
                                                        method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"
                                                            onclick="return confirm('{{ __('Are you sure to delete?') }}')">
                                                            <i class="fa fa-fw fa-trash"></i> {{ __('Delete') }}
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
