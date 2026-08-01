@extends('layouts.test')

@section('template_title')
    {{ __('Créer') }} Étudiant
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fa fa-user-graduate"></i> {{ __('Créer un Étudiant') }}
                        </h5>
                        <a class="btn btn-light btn-sm" href="{{ route('etudiants.index') }}">
                            <i class="fa fa-arrow-left"></i> {{ __('Retour') }}
                        </a>
                    </div>
                    <div class="card-body bg-light">
                        <form method="POST" action="{{ route('etudiants.store') }}" role="form" enctype="multipart/form-data">
                            @csrf

                            @include('etudiant.form')

                            <div class="mt-3">
                            
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection