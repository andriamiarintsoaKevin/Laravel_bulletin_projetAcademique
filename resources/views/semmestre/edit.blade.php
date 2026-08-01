
@extends('layouts.test')

@section('template_title')
    {{ __('Modifier') }} Semestre
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fa fa-edit"></i> {{ __('Modifier le Semestre') }}
                        </h5>
                        <a class="btn btn-light btn-sm" href="{{ route('semmestres.index') }}">
                            <i class="fa fa-arrow-left"></i> {{ __('Retour') }}
                        </a>
                    </div>
                    <div class="card-body bg-light">
                        <form method="POST" action="{{ route('semmestres.update', $semmestre->id) }}" role="form" enctype="multipart/form-data">
                            {{ method_field('PATCH') }}
                            @csrf

                            @include('semmestre.form')

                            <div class="mt-3">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fa fa-save"></i> {{ __('Enregistrer les modifications') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection