<!--item -->
<div class="md-3 mt-2">
    <label for="inputitem">{{ __('Item') }}</label>
    <div class="input-group">
        <select id="inputitem" name="item" class="form-control">            
            @foreach ($items as $item)
                @if ($prestamo->item_id == $item['id'])
                    <option value="{{ $item['id'] }}" {{ old('item') == $item['id'] ? 'selected' : '' }} selected>
                        {{ $item['nombre'] }}
                    </option>
                @else
                    <option value="{{ $item['id'] }}" {{ old('item') == $item['id'] ? 'selected' : '' }}>
                        {{ $item['nombre'] }}
                    </option>
                @endif
            @endforeach
        </select>
        <div class="input-group-append">
            <div class="input-group-text">
                <span class="fas fa-database {{ config('adminlte.classes_auth_icon', '') }}"></span>
            </div>
        </div>
    </div>
</div>

<!--Inventarios -->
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
            value="{{ old('cantidad', $prestamo->cantidad) }}" placeholder="{{ __('') }}" autofocu>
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



