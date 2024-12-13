@extends('adminlte::page')

@section('title', 'users')

@section('content_header')
    <h1> </h1>
@stop

@section('content')
    <a href="{{ route('user.create') }}" class="btn btn-success">
        {{ __('+ Nuevo user') }}
    </a>
    @livewire('admin.users-index')
@stop

@section('css')

@stop

@section('js')

@stop