@extends('adminlte::page')

@section('title', 'Editar Préstamo')

@section('content_header')
    <h1>Editar Préstamo para el Evento "{{ $evento->nombre }}"</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('evento.update-prestamo', ['evento' => $evento->id, 'prestamo' => $prestamo->id]) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Item -->
                <div class="form-group">
                    <label for="item_id">Ítem</label>
                    <select id="item_id" name="item_id" class="form-control">
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}" {{ $item->id == $prestamo->item_id ? 'selected' : '' }}>
                                {{ $item->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Cantidad -->
                <div class="form-group">
                    <label for="cantidad">Cantidad</label>
                    <input type="number" name="cantidad" id="cantidad" value="{{ $prestamo->cantidad }}" class="form-control" required>
                </div>

                <!-- Botones -->
                <div class="form-group text-center">
                    <button type="submit" class="btn btn-success">Guardar Cambios</button>
                    <a href="{{ route('evento.listar_prestamos', $evento->id) }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@stop
