@extends('adminlte::page')

@section('title', 'Evento')

@section('content_header')
    <h1> </h1>
@stop

@section('content')
    <a href="{{ route('evento.create') }}" class="btn btn-success">
        {{ __('+ Nuevo Evento') }}
    </a>
    <button id="toggleView" class="btn btn-secondary" wire:click="$emit('toggleActivos')">Mostrar Activos</button>
    @livewire('admin.eventos-index')
@stop

@section('css')

@stop

@section('js')
<script>
     document.addEventListener('livewire:load', function () {
            Livewire.on('toggleButtonText', function (mostrarActivos) {
                const button = document.getElementById('toggleView');
                button.textContent = mostrarActivos ? 'Mostrar Todos' : 'Mostrar Activos';
            });
        });
</script>
@stop
