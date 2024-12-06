@extends('adminlte::page')

@section('title', 'Prestamo')

@section('content_header')
    <h1> </h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('prestamo.store') }}" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="evento" value="{{ $evento->id }}">
                @csrf
                @include('prestamo.partials.form-prestamo')
                <!-- botones -->
                <div class="col-xs-12 col-sm-12 col-md-12 mt-3">
                    <a class="btn grey btn-outline-secondary"
                        href="{{ route('prestamo.index', $evento->id) }}">{{ __('Cancelar') }}</a>
                    <button type="submit" class="btn btn-success">{{ __('Enviar') }}</button>
                </div>
            </form>
        </div>
    </div>
@stop

@section('css')

@stop

@section('js')
