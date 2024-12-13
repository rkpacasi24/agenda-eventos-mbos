@extends('adminlte::page')

@section('title', 'Editar Usuario')

@section('content_header')
    <div class="row-right">
        <a class="btn btn-light btn-md float-right" href="{{ route('user.index') }}">
            <i class="fas fa-sign-in-alt  text-gray-300"></i> Atras
        </a>
    </div>
    <div class="text-center">
        <h1 class="font-weight-bold text-danger ">ACTUALIZACION DE USUARIO</h1>
    </div>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('productos.item.update', $item) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('put')
                @include('user.partials.form-user')
            </form>
        </div>
    </div>
@stop

@section('css')

@stop

@section('js')

@stop