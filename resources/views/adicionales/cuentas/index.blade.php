@extends('adminlte::page')

@section('title', 'Cuenta')

@section('content_header')
    <h1>Gestión de Cuentas Bancarias de la Institución</h1>
@stop


@section('content')
    <a href="{{ route('adicionales.cuentas.create') }}" class="btn btn-success">
        {{ __('+ Nueva Cuenta Bancaria') }}
    </a>
    @livewire('admin.cuentas-index')
@stop

@section('css')

@stop

@section('js')

@stop
