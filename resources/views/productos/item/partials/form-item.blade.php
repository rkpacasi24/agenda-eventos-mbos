<!--Nombre -->
<div class="md-3 mt-2">
    <label for="inputNombre">{{ __('Nombre') }}</label>
    <div class="input-group">
        <input type="text" id="nombre" name="nombre"
            class="form-control to-uppercase @error('nombre') is-invalid @enderror"
            value="{{ old('nombre', $item->nombre) }}" placeholder="{{ __('') }}" autofocu>
        <div class="input-group-append">
            <div class="input-group-text">
                <span class="fas fa-user {{ config('adminlte.classes_auth_icon', '') }}"></span>
            </div>
        </div>
        @error('nombre')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
<!--Cantidad -->
<div class="md-3 mt-2">
    <label for="inputCantidad">{{ __('Cantidad') }}</label>
    <div class="input-group">
        <input type="text" id="cantidad" name="cantidad"
            class="form-control to-uppercase @error('cantidad') is-invalid @enderror"
            value="{{ old('cantidad', $item->cantidad) }}" placeholder="{{ __('') }}" autofocu>
        <div class="input-group-append">
            <div class="input-group-text">
                <span class="fas fa-database {{ config('adminlte.classes_auth_icon', '') }}"></span>
            </div>
        </div>
        @error('cantidad')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
<!--Categoria -->
<div class="md-3 mt-2">
    <label for="inputCategoria">{{ __('Categoria') }}</label>
    <div class="input-group">
        <select id="inputCategoria" name="categoria" class="form-control">
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria['id'] }}" 
                    {{ $item->categoria_id == $categoria['id'] || old('categoria') == $categoria['id'] ? 'selected' : '' }}>
                    {{ $categoria['nombre'] }}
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
<!--Descripcion -->
<div class="md-3 mt-2">
    <label for="inputDescripcion">{{ __('Descripcion') }}</label>
    <div class="input-group">
        <textarea id="descripcion" name="descripcion" class="form-control">{{ old('descripcion', $item->descripcion) }}</textarea>
    </div>
</div>
<!-- botones -->
<div class="col-xs-12 col-sm-12 col-md-12 mt-3">
    <a class="btn grey btn-outline-secondary" href="{{ route('productos.item.index') }}">{{ __('Cancelar') }}</a>
    <button type="submit" class="btn btn-success">{{ __('Enviar') }}</button>
</div>
