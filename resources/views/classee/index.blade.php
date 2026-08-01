
@extends('layouts.test')

@section('template_title')
    {{ __('Classes') }}
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fa fa-book-reader"></i> {{ __('Liste des Classes') }}
                        </h5>
                        <a href="{{ route('classees.create') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-plus"></i> {{ __('Créer une nouvelle classe') }}
                        </a>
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
                                        <th><i class="fa fa-school"></i> {{ __('Classe') }}</th>
                                        <th class="text-center"><i class="fa fa-cogs"></i> {{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($classees as $classee)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            <td>{{ $classee->classe }}</td>
                                            <td class="d-flex justify-content-center">
                                                <a class="btn btn-sm btn-primary me-2"
                                                    href="{{ route('classees.show', $classee->id) }}">
                                                    <i class="fa fa-fw fa-eye"></i> {{ __('Afficher') }}
                                                </a>
                                                <a class="btn btn-sm btn-success me-2"
                                                    href="{{ route('classees.edit', $classee->id) }}">
                                                    <i class="fa fa-fw fa-edit"></i> {{ __('Modifier') }}
                                                </a>
                                                <form action="{{ route('classees.destroy', $classee->id) }}" method="POST">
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
                            {{ __('Affichage de') }} {{ $classees->firstItem() }} {{ __('à') }} {{ $classees->lastItem() }}
                            {{ __('sur') }} {{ $classees->total() }} {{ __('entrées') }}
                        </span>
                        {!! $classees->links('vendor.pagination.bootstrap-5') !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection