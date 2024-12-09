<div class="row">
    <div class="col-5">
        <label for="inputitem">{{ __('Item') }}</label>
        <div class="input-group">
            <select id="inputitem" name="item" class="form-control" autocomplete="off">
                <option value="" selected="selected">Elija una opción</option>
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
            <div class="row">
                <div class="col-6">
                    <ul>
                        <li><a href="javascript:void(0)" onclick="seleccionar_todos_pinventario()">Seleccionar todos</a></li>
                        <li><a href="javascript:void(0)" onclick="seleccionar_sig_pinventario(10)">Seleccionar siguientes 10</a></li>
                        <li><a href="javascript:void(0)" onclick="seleccionar_sig_pinventario(100)">Seleccionar siguientes 100</a></li>
                        <li><a href="javascript:void(0)" onclick="seleccionar_sig_pinventario(1000)">Seleccionar siguientes 1000</a></li>
                    </ul>
                </div>
                <div class="col-6">
                    <ul>
                        <li><a href="javascript:void(0)" onclick="deseleccionar_todos_pinventario()">Deseleccionar todos</a></li>
                    </ul>
                </div>
            </div>
            <div id="inventariosList" class="tabla-lista-prestamos">
                Inventario
            </div>
        </div>
    </div>

    <div class="col-2">
        <a href="javascript:void(0)" id="adicionar-a-la-lista">Agregar&gt;&gt;</a>
    </div>

    <div class="col-5">
        <span>Resúmen</span>
        <div id="resumen-lista-prestamos">-</div>
        <span>Lista de préstamos <a href="javascript:void(0)" onclick="quitar_todo_de_lista_prestamos()">Quitar todos</a></span>
        <div id="lista-prestamos" class="tabla-lista-prestamos"></div>
    </div>
</div>
