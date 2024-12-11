@extends('adminlte::page')

@section('title', 'Ubicaciones')

@section('content_header')
<h2></h2>
@stop

@section('content')
    <a href="{{ route('adicionales.ubicacions.create') }}" class="btn btn-success">
        {{ __('+ Nueva Ubicación') }}
    </a>
    @livewire('admin.ubicacions-index')
@stop

@section('css')

@stop

@section('js')

@stop
