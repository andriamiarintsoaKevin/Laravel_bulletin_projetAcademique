@extends('layouts.test')

@section('template_title')
    Semestres
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <span id="card_title" class="fw-bold">
                                <i class="fa fa-calendar-week"></i> {{ __('Semestres') }}
                            </span>
                            <a href="{{ route('semmestres.create') }}" class="btn btn-light btn-sm">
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
                                <thead class="thead bg-light">
                                    <tr>
                                        <th>No</th>
                                        <th><i class="fa fa-calendar-alt"></i> {{ __('Semestre') }}</th>
                                        <th class="text-center"><i class="fa fa-cogs"></i> {{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($semmestres as $semmestre)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            <td>{{ $semmestre->semmestre }}</td>
                                            <td class="d-flex justify-content-center">
                                                <a class="btn btn-sm btn-primary me-2"
                                                    href="{{ route('semmestres.show', $semmestre->id) }}">
                                                    <i class="fa fa-fw fa-eye"></i> {{ __('Afficher') }}
                                                </a>
                                                <a class="btn btn-sm btn-success me-2"
                                                    href="{{ route('semmestres.edit', $semmestre->id) }}">
                                                    <i class="fa fa-fw fa-edit"></i> {{ __('Modifier') }}
                                                </a>
                                                <form action="{{ route('semmestres.destroy', $semmestre->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="event.preventDefault(); confirm('Êtes-vous sûr de vouloir supprimer ?') ? this.closest('form').submit() : false;">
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
                            {{ __('Affichage de') }} {{ $semmestres->firstItem() }} {{ __('à') }} {{ $semmestres->lastItem() }}
                            {{ __('sur') }} {{ $semmestres->total() }} {{ __('entrées') }}
                        </span>
                        {!! $semmestres->withQueryString()->links() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection