@extends('adminlte::page')

@section('title', 'Evento')

@section('content_header')
    <h1> </h1>
@stop

@section('content')
    <a href="{{ route('evento.create') }}" class="btn btn-success">
        {{ __('+ Nuevo Evento') }}
    </a>
    @livewire('admin.eventos-index')
@stop

@section('css')

@stop

@section('js')

@stop
