@extends('adminlte::page')

@section('title', 'inventario')

@section('content_header')
    <div class="row-right">
        <a class="btn btn-light btn-md float-right" href="{{ route('productos.inventario.index') }}">
            <i class="fas fa-sign-in-alt  text-gray-300"></i> Atras
        </a>
    </div>
    <div class="text-center">
        <h1 class="font-weight-bold text-danger ">REGISTRO NUEVO INVENTARIO</h1>
    </div>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('productos.inventario.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('productos.inventario.partials.form-inventario')
            </form>
        </div>
    </div>
@stop

@section('css')

@stop

@section('js')

@stop
