@extends('adminlte::page')

@section('title', 'Ministerios')

@section('content_header')
    <h1>Gestión de Ministerios/Departamentos/Instituciones</h1>
@stop

@section('content')
    <a href="{{ route('adicionales.ministerios.create') }}" class="btn btn-success">
        {{ __('+ Nuevo Ministerio') }}
    </a>
    @livewire('admin.ministerios-index')
@stop

@section('css')

@stop

@section('js')

@stop
