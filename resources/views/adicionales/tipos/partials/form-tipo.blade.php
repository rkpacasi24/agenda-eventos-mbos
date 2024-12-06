<div class="container mt-4">
    <div class="form-row">
        <!-- TIPO DE EVENTOS -->
        <div class="form-group col-md-12">
            <label for="inputNombre">{{ __('Tipo de Evento') }}</label>
            <input type="text" id="inputNombre" name="nombre"
                class="form-control @error('nombre') is-invalid @enderror"
                value="{{ old('nombre', $tipo->nombre?? '') }}" placeholder="{{ __('Ingrese el Tipo de Evento') }}">
            @error('nombre')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <!-- Botones -->
    <div class="form-group text-right">
        <a class="btn btn-outline-secondary" href="{{ route('adicionales.tipos.index') }}">{{ __('Cancelar') }}</a>
        <button type="submit" class="btn btn-success">{{ __('Guardar') }}</button>
    </div>
</div>
