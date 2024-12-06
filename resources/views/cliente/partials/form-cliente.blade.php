<div class="container mt-4">
    <!-- Fila única: Nombre, CI y Celular -->
    <div class="form-row">
        <!-- Campo Nombre -->
        <div class="form-group col-md-4">
            <label for="inputNombre">{{ __('Nombre') }}</label>
            <input type="text" id="inputNombre" name="nombre"
                class="form-control @error('nombre') is-invalid @enderror"
                value="{{ old('nombre', $cliente->nombre ?? '') }}" placeholder="{{ __('Nombre del Cliente') }}">
            @error('nombre')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Campo CI -->
        <div class="form-group col-md-4">
            <label for="inputCi">{{ __('CI') }}</label>
            <input type="text" id="ci" name="ci"
                class="form-control to-uppercase @error('ci') is-invalid @enderror"
                value="{{ old('ci', $cliente->ci ?? '') }}" placeholder="{{ __('Cédula de Identidad') }}">
            @error('ci')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Campo Celular -->
        <div class="form-group col-md-4">
            <label for="celular">{{ __('Celular') }}</label>
            <input type="text" id="celular" name="celular" 
                class="form-control @error('celular') is-invalid @enderror"
                value="{{ old('celular', $cliente->celular ?? '') }}" placeholder="{{ __('Ingrese el número de celular') }}">
            @error('celular')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <!-- Botones -->
    <div class="form-group text-right">
        <a class="btn btn-outline-secondary" href="{{ route('cliente.index') }}">{{ __('Cancelar') }}</a>
        <button type="submit" class="btn btn-success">{{ __('Guardar') }}</button>
    </div>
</div>
