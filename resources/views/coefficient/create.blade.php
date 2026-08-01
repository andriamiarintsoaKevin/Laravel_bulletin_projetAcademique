
@extends('layouts.test')

@section('template_title')
    {{ __('Créer') }} Coefficient
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fa fa-balance-scale"></i> {{ __('Créer un Coefficient') }}
                        </h5>
                        <a class="btn btn-light btn-sm" href="{{ route('coefficients.index') }}">
                            <i class="fa fa-arrow-left"></i> {{ __('Retour') }}
                        </a>
                    </div>
                    <div class="card-body bg-light">
                        <form method="POST" action="{{ route('coefficients.store') }}" role="form" enctype="multipart/form-data">
                            @csrf

                            @include('coefficient.form')

                            <div class="mt-3">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fa fa-save"></i> {{ __('Enregistrer') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection