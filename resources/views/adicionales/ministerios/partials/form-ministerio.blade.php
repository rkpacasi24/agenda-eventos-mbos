<div class="container mt-4">
    <!-- Fila única: MINISTERIO -->
    <div class="form-row">
        <!-- MINISTERIO -->
        <div class="form-group col-md-12">
            <label for="inputNombre">{{ __('Nombre del Ministerio') }}</label>
            <input type="text" id="inputNombre" name="nombre"
                class="form-control @error('nombre') is-invalid @enderror"
                value="{{ old('nombre', $ministerio->nombre ?? '') }}" placeholder="{{ __('Ingrese el nombre del Ministerio') }}">
            @error('nombre')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <!-- Botones -->
    <div class="form-group text-right">
        <a class="btn btn-outline-secondary" href="{{ route('adicionales.cuentas.index') }}">{{ __('Cancelar') }}</a>
        <button type="submit" class="btn btn-success">{{ __('Guardar') }}</button>
    </div>
</div>
