@extends('adminlte::page')

@section('title', 'Nueva Ubicación')

@section('content_header')
    <div class="row-right">
        <a class="btn btn-light btn-md float-right" href="{{ route('adicionales.ubicacions.index') }}">
            <i class="fas fa-sign-in-alt  text-gray-300"></i> Atrás
        </a>
    </div>
    <div class="text-center">
        <h1 class="font-weight-bold text-danger ">REGISTRO NUEVA UBICACIÓN</h1>
    </div>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('adicionales.ubicacions.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('adicionales.ubicacions.partials.form-ubicacion')
            </form>
        </div>
    </div>
@stop

@section('css')

@stop

@section('js')

@stop
