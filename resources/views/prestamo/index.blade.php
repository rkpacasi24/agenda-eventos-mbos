@extends('adminlte::page')

@section('title', 'Prestamo')

@section('content')
    <div class="row mb-2">
        {{-- Botón "Atrás" dinámico dependiendo del contexto --}}
        @if(isset($evento))
            <a class="btn btn-light btn-md float-right" href="{{ route('eventos.index') }}">
                <i class="fas fa-sign-in-alt text-gray-300"></i> Atrás
            </a>
        @elseif(isset($requerimiento))
            <a class="btn btn-light btn-md float-right" href="{{ route('requerimientos.index') }}">
                <i class="fas fa-sign-in-alt text-gray-300"></i> Atrás
            </a>
        @else
        <a class="btn btn-light btn-md float-right" href="{{ url()->previous() }}">
            <i class="fas fa-sign-in-alt text-gray-300"></i> Atrás
        </a>
        @endif
    </div>

    {{-- Contenido principal de la vista --}}
    @if(isset($evento))
        <a href="{{ route('prestamo.create', ['evento' => $evento->id]) }}" class="btn btn-success">
            {{ __('+ Agregar Item a Evento') }}
        </a>
        @livewire('admin.prestamos-index', ['evento' => $evento->id])
    @elseif(isset($requerimiento))
        <a href="{{ route('prestamo.create', ['requerimiento' => $requerimiento->id]) }}" class="btn btn-success">
            {{ __('+ Agregar Item a RequerimientVVFVo') }}
        </a>
        @livewire('admin.prestamos-index', ['requerimiento' => $requerimiento->id])
    @else
        Nada por aqui
    @endif

@stop


@section('css')

@stop

@section('js')

@stop