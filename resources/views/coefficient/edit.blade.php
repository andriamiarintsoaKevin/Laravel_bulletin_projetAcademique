@extends('layouts.test')

@section('template_title')
    {{ __('Modifier') }} Coefficient
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fa fa-balance-scale"></i> {{ __('Modifier le Coefficient') }}
                        </h5>
                        <a class="btn btn-light btn-sm" href="{{ route('coefficients.index') }}">
                            <i class="fa fa-arrow-left"></i> {{ __('Retour') }}
                        </a>
                    </div>
                    <div class="card-body bg-light">
                        <form method="POST" action="{{ route('coefficients.update', $coefficient->id) }}" role="form"
                            enctype="multipart/form-data">
                            {{ method_field('PATCH') }}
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
