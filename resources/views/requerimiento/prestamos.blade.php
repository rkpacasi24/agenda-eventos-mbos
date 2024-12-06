@extends('adminlte::page')

@section('title', 'Préstamos del Requerimiento')

@section('content')
<div class="row mb-2">
    {{-- Botón "Atrás" --}}
    <a class="btn btn-light btn-md float-right" href="{{ route('requerimiento.edit', $requerimiento->id) }}">
        <i class="fas fa-sign-in-alt text-gray-300"></i> Atrás
    </a>
</div>

{{-- Formulario para agregar prestamos --}}
<div class="card mb-3">
    <div class="card-header">
        <h5>Agregar Préstamo</h5>
    </div>
    <div class="card-body">
        <form id="prestamoForm">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="item_id">Ítem</label>
                    <select id="item_id" name="item_id" class="form-control" required>
                        <option value="">Seleccione un ítem</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            {{--Listado de inventario--}}
            <div id="inventariosContainer" class="mt-4" style="display: none;">
                <h5>Inventarios Disponibles</h5>
                <div id="inventariosList">Seleccione un ítem para cargar los inventarios.</div>
            </div>   
            {{-- Boton para enviar el formulario --}}
            <div class="form-group text-right mt-3">
                <button type="submit" class="btn btn-success">Guardar Préstamo</button>
            </div>
        </form>
    </div>
</div>

{{-- Tabla para listar los préstamos actuales --}}
        @livewire('admin.prestamos-index', ['requerimiento' => $requerimiento->id])
    

@stop

@section('css')
@stop

@section('js')
<script>
    $(document).ready(function () {
        $('#item_id').change(function () {
            const itemId = $(this).val();

            if (!itemId) {
                $('#inventariosContainer').hide();
                return;
            }

            // Realiza la solicitud AJAX para cargar los inventarios
            $.ajax({
                url: `/get-inventarios-by-item/${itemId}`, // Ruta para obtener inventarios
                type: 'GET',
                success: function (response) {
                    $('#inventariosList').empty();
                    if (response.length > 0) {
                        response.forEach(function (inventario) {
                            const html = `
                                <div class="form-check">
                                    <input type="checkbox" name="inventario_id[]" class="form-check-input" id="inventario-${inventario.id}" value="${inventario.id}">
                                    <label class="form-check-label" for="inventario-${inventario.id}">
                                        ${inventario.nombre} - ${inventario.estado} (${inventario.cantidad_disponible})
                                    </label>
                                </div>
                            `;
                            $('#inventariosList').append(html);
                        });
                        $('#inventariosContainer').show();
                    } else {
                        $('#inventariosList').append('<p>No hay inventarios disponibles para este ítem.</p>');
                        $('#inventariosContainer').show();
                    }
                },
                error: function (error) {
                    console.error('Error al obtener los inventarios:', error);
                }
            });
        });
    });
</script>
@stop
