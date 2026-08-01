@extends('layouts.app')

@section('template_title')
    {{ $contenir->name ?? __('Show') . " " . __('Contenir') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Contenir</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('contenirs.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Bulletins Id:</strong>
                                    {{ $contenir->bulletins_id }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Matieres Id:</strong>
                                    {{ $contenir->matieres_id }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Note:</strong>
                                    {{ $contenir->note }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Observation:</strong>
                                    {{ $contenir->observation }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
