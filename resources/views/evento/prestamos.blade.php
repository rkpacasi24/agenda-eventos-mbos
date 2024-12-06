@extends('adminlte::page')

@section('title', 'Prestamos del evento')

@section('content')
    <div class="row mb-2">
        {{-- Botón "Atrás" dinámico dependiendo del contexto --}}
        <a class="btn btn-light btn-md float-right" href="{{ route('evento.edit', $evento->id) }}">
            <i class="fas fa-sign-in-alt text-gray-300"></i> Atrás
        </a>
    </div>

    {{-- Contenido principal de la vista --}}
    <a href="{{ route('evento.crear_prestamo', ['evento_id' => $evento->id]) }}" class="btn btn-success">
        {{ __('+ Agregar Item a Evento') }}
    </a>
    @livewire('admin.prestamos-index', ['evento' => $evento->id])
@stop


@section('css')

@stop

@section('js')

@stop