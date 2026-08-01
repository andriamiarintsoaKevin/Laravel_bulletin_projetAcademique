
@extends('layouts.test')

@section('template_title')
    {{ $coefficient->name ?? __('Afficher') . ' ' . __('Coefficient') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fa fa-balance-scale"></i> {{ __('Détails du Coefficient') }}
                        </h5>
                        <a class="btn btn-light btn-sm" href="{{ route('coefficients.index') }}">
                            <i class="fa fa-arrow-left"></i> {{ __('Retour') }}
                        </a>
                    </div>

                    <div class="card-body bg-light">
                        <div class="form-group mb-3">
                            <strong><i class="fa fa-balance-scale"></i> {{ __('Coefficient :') }}</strong>
                            <span class="text-secondary">{{ $coefficient->coefficient }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection