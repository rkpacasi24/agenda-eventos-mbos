@extends('adminlte::page')

@section('title', 'Tipo de Eventos')

@section('content_header')
    <h1>Gestión de Tipos de Evento</h1>
@stop

@section('content')
    <a href="{{ route('adicionales.tipos.create') }}" class="btn btn-success">
        {{ __('+ Nuevo Tipo de Evento') }}
    </a>
    @livewire('admin.tipos-index')
@stop

@section('css')

@stop

@section('js')

@stop
