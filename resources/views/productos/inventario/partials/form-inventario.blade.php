@extends('adminlte::page')

@section('title', 'Crear Inventario')

@section('content')
<div class="card mt-4">
    <div class="card-body">
        <form action="{{ route('productos.inventario.store') }}" method="POST">
            @csrf

            <!-- Código -->
            <div class="md-3 mt-2">
                <label for="codigo">{{ __('Código') }}</label>
                <div class="input-group">
                    <input type="text" id="codigo" name="codigo"
                           class="form-control @error('codigo') is-invalid @enderror"
                           value="{{ old('codigo') }}" placeholder="Ingrese el código">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-barcode {{ config('adminlte.classes_auth_icon', '') }}"></span>
                        </div>
                    </div>
                    @error('codigo')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
            </div>

            <!-- Item -->
            <div class="md-3 mt-2">
                <label for="item_id">{{ __('Item') }}</label>
                <div class="input-group">
                    <select id="item_id" name="item_id"
                            class="form-control @error('item_id') is-invalid @enderror">
                        <option value="" disabled selected>Seleccione un item</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}"
                                {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nombre }}
                            </option>
                        @endforeach
                    </select>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-database {{ config('adminlte.classes_auth_icon', '') }}"></span>
                        </div>
                    </div>
                    @error('item_id')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
            </div>

            <!-- Descripción -->
            <div class="md-3 mt-2">
                <label for="descripcion">{{ __('Descripción') }}</label>
                <div class="input-group">
                    <textarea id="descripcion" name="descripcion"
                              class="form-control @error('descripcion') is-invalid @enderror"
                              placeholder="Ingrese una descripción">{{ old('descripcion') }}</textarea>
                </div>
                @error('descripcion')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>

            <!-- Estado -->
            <div class="md-3 mt-2">
                <label for="estado">Estado</label>
                <select id="estado" name="estado" class="form-control">
                    <option value="POR CONFIRMAR"
                        {{ old('estado', $evento->estado ?? 'DISPONIBLE') == 'DISPONIBLE' ? 'selected' : '' }}>
                        DISPONIBLE
                    </option>
                    <option value="DAÑADO"
                        {{ old('estado', $evento->estado ?? 'DISPONIBLE') == 'DAÑADO' ? 'selected' : '' }}>
                        DAÑADO
                    </option>
                    <option value="EN MANTENIMIENTO"
                        {{ old('estado', $evento->estado ?? 'DISPONIBLE') == 'EN MANTENIMIENTO' ? 'selected' : '' }}>
                        EN MANTENIMIENTO
                    </option>
                    <option value="EXTRAVIADO"
                        {{ old('estado', $evento->estado ?? 'DISPONIBLE') == 'EXTRAVIADO' ? 'selected' : '' }}>
                        EXTRAVIADO
                    </option>
                    <option value="NO DISPONIBLE"
                        {{ old('estado', $evento->estado ?? 'DISPONIBLE') == 'NO DISPONIBLE' ? 'selected' : '' }}>
                        NO DISPONIBLE
                    </option>
                </select>
                @error('estado')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>

            <!-- Botones -->
            <div class="col-xs-12 col-sm-12 col-md-12 mt-3 text-center">
                <a href="{{ route('productos.inventario.index') }}" class="btn btn-outline-secondary">
                    {{ __('Cancelar') }}
                </a>
                <button type="submit" class="btn btn-success">
                    {{ __('Guardar') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
