<div class="row">
    <div class="col-4">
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

        <div id="inventariosContainer" class="">
            <h5>Inventarios</h5>
            <div id="inventariosList">Inventario</div>
        </div>
    </div>

    <div class="col-4">
        <a href="#" id="adicionar-a-la-lista">Agregar&gt;&gt;</a>
    </div>

    <div class="col-4">
        <span>Lista de préstamos</span>
        <div id="lista-prestamos"></div>
    </div>
</div>
