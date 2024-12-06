@extends('adminlte::page')

@section('title', 'Cliente')

@section('content_header')
    <div class="row-right">
        <a class="btn btn-light btn-md float-right" href="{{ route('cliente.index') }}">
            <i class="fas fa-sign-in-alt  text-gray-300"></i> Atrás
        </a>
    </div>
    <div class="text-center">
        <h1 class="font-weight-bold text-danger ">REGISTRO NUEVO CLIENTE</h1>
    </div>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('cliente.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('cliente.partials.form-cliente')
            </form>
        </div>
    </div>
@stop

@section('css')

@stop

@section('js')

@stop