@extends('adminlte::page')

@section('title', 'Item')

@section('content_header')
    <h1>Gestión de Items </h1>
@stop

@section('content')
    <a href="{{ route('productos.item.create') }}" class="btn btn-success">
        {{ __('+ Nuevo Item') }}
    </a>
    @livewire('admin.items-index')
@stop

@section('css')

@stop

@section('js')

@stop
