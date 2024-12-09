@extends('adminlte::page')

@section('title', 'Requerimiento')

@section('content_header')
    <div class="row-right">
        <a class="btn btn-light btn-md float-right" href="{{ route('requerimiento.index') }}">
            <i class="fas fa-sign-in-alt  text-gray-300"></i> Atrás
        </a>
    </div>
    <div class="text-center">
        <h1 class="font-weight-bold text-danger ">ACTUALIZACIÓN DE REQUERIMIENTO</h1>
    </div>
@stop

@section('content')

    <ul class="nav nav-tabs" id="requerimiento-tab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="datos-requerimiento-tab" data-toggle="pill" href="#datos-requerimiento" role="tab"
            aria-controls="datos-requerimiento" aria-selected="true">Datos del requerimiento</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="prestamos-requerimiento-tab" data-toggle="pill" href="#prestamos-requerimiento" role="tab"
            aria-controls="prestamos-requerimiento" aria-selected="false">Préstamos</a>
        </li>
    </ul>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('requerimiento.update', $requerimiento) }}" method="POST" enctype="multipart/form-data">
                <div class="tab-content" id="requerimiento-tabContent">
                    <div class="tab-pane fade show active" id="datos-requerimiento" role="tabpanel"
                         aria-labelledby="datos-requerimiento-tab">
                        @csrf
                        @include('requerimiento.partials.datos-requerimiento')
                    </div>
                    <div class="tab-pane fade" id="prestamos-requerimiento" role="tabpanel"
                         aria-labelledby="prestamos-requerimiento-tab">
                        @include('requerimiento.partials.prestamos-requerimiento')
                    </div>
                </div>

                <!-- Botones -->
                <div class="form-group text-right">
                    <a class="btn btn-outline-secondary" href="{{ route('requerimiento.index') }}">{{ __('Cancelar') }}</a>
                    <button type="submit" class="btn btn-success">{{ __('Guardar') }}</button>
                </div>
            </form>
        </div>
    </div>
@stop

@include('requerimiento.partials.scripts')
@include('requerimiento.partials.css')

