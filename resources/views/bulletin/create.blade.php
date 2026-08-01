@extends('layouts.test')

@section('template_title')
    {{ __('Créer') }} Bulletin
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">

                <div class="card card-default">
                    <div class="card-header">
                        <span class="card-title">{{ __('Créer') }} Bulletin</span>
                    </div>
                    <div class="card-body bg-white">
                        <form method="POST" action="{{ route('bulletins.store') }}" role="form"
                            enctype="multipart/form-data">
                            @csrf

                            @include('bulletin.form')

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection