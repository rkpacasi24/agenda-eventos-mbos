<div class="container mt-4">
    <div class="form-row">
        <!-- Campo Nombre del Banco -->
        <div class="form-group col-md-6">
            <label for="inputNombre">{{ __('Nombre de la Cuenta') }}</label>
            <input type="text" id="inputNombre" name="nombre"
                class="form-control @error('nombre') is-invalid @enderror"
                value="{{ old('nombre', $cuenta->nombre ?? '') }}" placeholder="{{ __('Ingrese el nombre del cliente') }}">
            @error('nombre')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Campo Número de Cuenta -->
        <div class="form-group col-md-6">
            <label for="inputNroCuenta">{{ __('Número de Cuenta') }}</label>
            <input type="text" id="inputNroCuenta" name="nrocuenta"
                class="form-control @error('nrocuenta') is-invalid @enderror"
                value="{{ old('nrocuenta', $cuenta->nrocuenta ?? '') }}" placeholder="{{ __('Ingrese el número de cuenta') }}">
            @error('nrocuenta')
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
