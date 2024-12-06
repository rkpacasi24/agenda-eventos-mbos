@extends('adminlte::page')

@section('title', 'Prestamo')

@section('content_header')
    <h1>Agregar préstamos al evento "{{$evento->nombre}}"</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('evento.store_prestamo', ['evento_id'=>$evento->id]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!--item -->
                <div class="md-3 mt-2">
                    <label for="inputitem">{{ __('Item') }}</label>
                    <div class="input-group">
                        <select id="inputitem" name="item" class="form-control">            
                            @foreach ($items as $item)
                            <option value="{{ $item['id'] }}">
                                {{ $item['nombre'] }}
                            </option>
                            @endforeach
                        </select>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-database {{ config('adminlte.classes_auth_icon', '') }}"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div id = "inventariosContainer" class="mt-4">
                    <h5>Inventarios</h5>
                    <div id="inventariosList">Inventario</div>
                </div>
                <!--Cantidad -->
                <div class="md-3 mt-2">
                    <label for="inputCantidad">{{ __('Cantidad') }}</label>
                    <div class="input-group">
                        <input type="text" id="cantidad" name="cantidad"
                            class="form-control to-uppercase @error('cantidad') is-invalid @enderror"
                            value="" placeholder="{{ __('') }}" autofocu>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user {{ config('adminlte.classes_auth_icon', '') }}"></span>
                            </div>
                        </div>
                        @error('cantidad')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- botones -->
                <div class="col-xs-12 col-sm-12 col-md-12 mt-3">
                    <a class="btn grey btn-outline-secondary"
                        href="{{ route('evento.index', $evento->id) }}">{{ __('Cancelar') }}</a>
                    <button type="submit" class="btn btn-success">{{ __('Enviar') }}</button>
                </div>
            </form>
        </div>
    </div>
@stop

@section('css')

@stop

@section('footer')
<script src="/vendor/jquery/jquery.min.js"></script>
<script>
    $(document).ready(function(){
        //trigger de event change
        //dentro de ese trigger hacer un ajax que devuleva el inventario de acuerdo con el item

        $('#inputitem').change(function () {
            const itemId = $(this).val();

            $.ajax({
                url: '/get-inventarios-by-item/' + itemId, 
                type: 'GET',
                data: {},
                success: function (response) {
                    console.log(response);
                    $('#inventariosList').empty();
                    if (response.data && response.data.length > 0) {
                        response.data.forEach(function (inventario) {
                            console.log(inventario);
                            html = '<div class="form-check">';
                            html += '<input type="checkbox" class="form-check-input" id="inventario-'+inventario.id+'" value="'+inventario.id+'">';
                            html += '<label class="form-check-label" for="inventario-'+inventario.id+'">';
                            html += inventario.codigo + ' - ' + inventario.descripcion;
                            html += '</label>';
                            html += '</div>';
                            $('#inventariosList').append(html);
                        });
                    } else {
                        $('#inventariosList').append('<p>No hay inventarios disponibles para este item.</p>');
                    }
                },
                error: function (error) {
                    console.error('Error al obtener los inventarios:', error);
                }
            });
        });

    });
</script>