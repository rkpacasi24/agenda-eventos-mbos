@extends('adminlte::page')

@section('title', 'Cliente')

@section('content_header')
    <h1> </h1>
@stop

@section('content')
    <a href="{{ route('cliente.create') }}" class="btn btn-success">
        {{ __('+ Nuevo Cliente') }}
    </a>
    @livewire('admin.clientes-index')
@stop

@section('css')

@stop

@section('js')

@stop
