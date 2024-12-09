@extends('adminlte::page')

@section('title', 'Evento')

@section('content_header')
    <div class="row-right">
        <a class="btn btn-light btn-md float-right" href="{{ route('evento.index') }}">
            <i class="fas fa-sign-in-alt  text-gray-300"></i> Atrás
        </a>
    </div>
    <div class="text-center">
        <h1 class="font-weight-bold text-danger ">ACTUALIZACIÓN DE EVENTO</h1>
    </div>
@stop

@section('content')
    <ul class="nav nav-tabs" id="evento-tab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="datos-evento-tab" data-toggle="pill" href="#datos-evento" role="tab"
               aria-controls="datos-evento" aria-selected="true">Datos del evento</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="prestamos-evento-tab" data-toggle="pill" href="#prestamos-evento" role="tab"
               aria-controls="prestamos-evento" aria-selected="false">Préstamos</a>
        </li>
    </ul>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('evento.update', $evento) }}" method="POST" enctype="multipart/form-data" id="form-evento">
                @csrf
                @method('put')
                <div class="tab-content" id="evento-tabContent">
                    <div class="tab-pane fade show active" id="datos-evento" role="tabpanel"
                         aria-labelledby="datos-evento-tab">
                        @include('evento.partials.datos-evento')
                    </div>
                    <div class="tab-pane fade" id="prestamos-evento" role="tabpanel"
                         aria-labelledby="prestamos-evento-tab">
                        @include('evento.partials.prestamos-evento')
                    </div>
                </div>

                <!-- Botones -->
                <div class="form-group text-right">
                    <a class="btn btn-outline-secondary" href="{{ route('evento.index') }}">{{ __('Cancelar') }}</a>
                    <button type="submit" class="btn btn-success">{{ __('Guardar') }}</button>
                </div>
            </form>
        </div>
    </div>
@stop

@include('evento.partials.scripts')
@include('evento.partials.css')
