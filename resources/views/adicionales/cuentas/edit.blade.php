@extends('adminlte::page')

@section('title', 'Editar Cuenta Bancaria')

@section('content_header')
    <div class="row-right">
        <a class="btn btn-light btn-md float-right" href="{{ route('adicionales.cuentas.index') }}">
            <i class="fas fa-sign-in-alt  text-gray-300"></i> Atrás
        </a>
    </div>
    <div class="text-center">
        <h1 class="font-weight-bold text-danger ">ACTUALIZACIÓN DE CUENTA BANCARIA</h1>
    </div>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('adicionales.cuentas.update', $cuenta) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('put')
                @include('adicionales.cuentas.partials.form-cuenta')
            </form>
        </div>
    </div>
@stop

@section('css')

@stop

@section('js')

@stop
