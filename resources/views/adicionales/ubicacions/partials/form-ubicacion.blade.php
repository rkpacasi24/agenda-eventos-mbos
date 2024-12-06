<div class="container mt-4">
    <!-- Fila única: ubicacion -->
    <div class="form-row">
        <!-- Ambiente -->
        <div class="form-group col-md-6">
            <label for="inputNombre">{{ __('Nombre del Ambiente') }}</label>
            <input type="text" id="inputNombre" name="nombre"
                class="form-control @error('nombre') is-invalid @enderror"
                value="{{ old('nombre', $ubicacion->nombre ?? '') }}" placeholder="{{ __('Ingrese el nombre del Ambiente') }}">
            @error('nombre')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        <!-- Descripcion -->
        <div class="form-group col-md-6">
            <label for="inputDireccion">{{ __('Descripcion') }}</label>
            <input type="text" id="inputDireccion" name="direccion"
                class="form-control @error('direccion') is-invalid @enderror"
                value="{{ old('direccion', $ubicacion->direccion ?? '') }}" placeholder="{{ __('Ingrese el nombre del Ministerio') }}">
            @error('direccion')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <!-- Botones -->
    <div class="form-group text-right">
        <a class="btn btn-outline-secondary" href="{{ route('adicionales.ubicacions.index') }}">{{ __('Cancelar') }}</a>
        <button type="submit" class="btn btn-success">{{ __('Guardar') }}</button>
    </div>
</div>
