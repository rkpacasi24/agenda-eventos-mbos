@extends('adminlte::page')

@section('title', 'Requerimiento')

@section('content_header')
    <h1> </h1>
@stop

@section('content')
    <a href="{{ route('requerimiento.create') }}" class="btn btn-success">
        {{ __('+ Nuevo Prestamo') }}
    </a>
    @livewire('admin.requerimientos-index')
@stop

@section('css')

@stop

@section('js')

@stop