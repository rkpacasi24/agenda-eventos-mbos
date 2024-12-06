@extends('adminlte::page')

@section('title', 'Editar Tipo de Evento')

@section('content_header')
    <div class="row-right">
        <a class="btn btn-light btn-md float-right" href="{{ route('adicionales.tipos.index') }}">
            <i class="fas fa-sign-in-alt  text-gray-300"></i> Atrás
        </a>
    </div>
    <div class="text-center">
        <h1 class="font-weight-bold text-danger ">ACTUALIZACIÓN DE TIPO DE EVENTO</h1>
    </div>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('adicionales.tipos.update', $tipo) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('put')
                @include('adicionales.tipos.partials.form-tipo')
            </form>
        </div>
    </div>
@stop

@section('css')

@stop

@section('js')

@stop
