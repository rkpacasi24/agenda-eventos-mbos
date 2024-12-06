@extends('adminlte::page')

@section('title', 'Prestamo')

@section('content_header')
    <h1>Agregar préstamos al Requerimiento "{{$requerimiento->descripcion}}"</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('requerimiento.store_prestamo', ['id' => $requerimiento->id]) }}" method="POST">
                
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
                        href="{{ route('requerimiento.index', $requerimiento->id) }}">{{ __('Cancelar') }}</a>
                    <button type="submit" class="btn btn-success">{{ __('Enviar') }}</button>
                </div>
            </form>
        </div>
    </div>
@stop

@section('css')

@stop

@section('js')
