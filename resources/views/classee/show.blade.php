
@extends('layouts.test')

@section('template_title')
    {{ $classee->name ?? __('Afficher') . ' ' . __('Classe') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fa fa-school"></i> {{ __('Détails de la Classe') }}
                        </h5>
                        <a class="btn btn-light btn-sm" href="{{ route('classees.index') }}">
                            <i class="fa fa-arrow-left"></i> {{ __('Retour') }}
                        </a>
                    </div>

                    <div class="card-body bg-light">
                        <div class="form-group mb-3">
                            <strong><i class="fa fa-school"></i> {{ __('Classe :') }}</strong>
                            <span class="text-secondary">{{ $classee->classe }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection