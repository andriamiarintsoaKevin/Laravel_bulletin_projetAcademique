
@extends('layouts.test')

@section('template_title')
    {{ $semmestre->name ?? __('Afficher') . " " . __('Semestre') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fa fa-calendar-week"></i> {{ __('Détails du Semestre') }}
                        </h5>
                        <a class="btn btn-light btn-sm" href="{{ route('semmestres.index') }}">
                            <i class="fa fa-arrow-left"></i> {{ __('Retour') }}
                        </a>
                    </div>

                    <div class="card-body bg-white">
                        <div class="form-group mb-3">
                            <h6 class="text-secondary">
                                <strong><i class="fa fa-info-circle"></i> {{ __('Semestre :') }}</strong>
                            </h6>
                            <p class="text-dark">{{ $semmestre->semmestre }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection