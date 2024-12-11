@extends('adminlte::page')

@section('title', 'Item')

@section('content_header')
    <h2></h2>
@stop

@section('content')
    <a href="{{ route('productos.inventario.create') }}" class="btn btn-success">
        {{ __('+ Nuevo Inventario') }}
    </a>
    @livewire('admin.inventarios-index')
@stop

@section('css')

@stop

@section('js')

@stop
