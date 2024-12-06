<div class="container mt-4">
    <!-- Fila 1: Nombre de Evento -->
    <div class="form-row">
        <div class="form-group col-md-12">
            <label for="inputNombre">{{ __('Nombre del Evento') }}</label>
            <input type="text" id="nombre" name="nombre"
                class="form-control to-uppercase @error('nombre') is-invalid @enderror"
                value="{{ old('nombre', $evento->nombre) }}" placeholder="{{ __('Nombre del Evento') }}" autofocus>
            @error('nombre')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <!-- Fila única: Encargado, CI y Celular -->
    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="Cliente">{{ __('Cliente') }}</label>
            <select id="Cliente" name="cliente_id" class="form-control" required onchange="updateClientDetails()" required>
                <option value="">Seleccione un cliente</option>
                @foreach ($clientes as $cliente)
                <option value="{{ $cliente->id }}" 
                    {{ old('cliente_id', $evento->cliente_id) == $cliente->id ? 'selected' : '' }}>
                    {{ $cliente->nombre }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-4">
            <label for="ci">{{ __('CI') }}</label>
            <input type="text" id="ci" name="ci" class="form-control" readonly
            value="{{ old('ci', $evento->cliente->ci ?? '') }}">
        </div>
        <div class="form-group col-md-4">
            <label for="celular">{{ __('Celular') }}</label>
            <input type="text" id="celular" name="celular" class="form-control" readonly
            value="{{ old('celular', $evento->cliente->celular ?? '') }}">
        </div>
    </div>

    <!-- Fila 3: Fecha y hora del Evento -->
        @if ($errors->any())
        <script>
            alert("{{ $errors->first() }}");
        </script>
    @endif

    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="fechahora_ini">Fecha y Hora de Inicio</label>
            <input type="datetime-local" class="form-control" id="fechahora_ini" name="fechahora_ini"
            value="{{ old('fechahora_ini', isset($evento->fechahora_ini) ? $evento->fechahora_ini->format('Y-m-d\TH:i') : ($fechaSeleccionada ? $fechaSeleccionada . 'T00:00' : '')) }}">
        </div>
        
        <div class="form-group col-md-6">
            <label for="fechahora_fin">Fecha y Hora de Finalización</label>
            <input type="datetime-local" class="form-control" id="fechahora_fin" name="fechahora_fin"
                value="{{ old('fechahora_fin', isset($evento) && $evento->fechahora_fin ? $evento->fechahora_fin->format('Y-m-d\TH:i') : '') }}"
                required>
        </div>
    </div>

    <!-- Fila 4: ubicacion y Ministerio, tipo de evento -->
    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="inputubicacion">{{ __('ubicacion') }}</label>
            <select id="inputubicacion" name="ubicacion" class="form-control">
                @foreach ($ubicacions as $ubicacion)
                    <option value="{{ $ubicacion['id'] }}"
                        {{ old('ubicacion', $evento->ubicacion_id) == $ubicacion['id'] ? 'selected' : '' }}>
                        {{ $ubicacion['nombre'] }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-4">
            <label for="inputMinisterio">{{ __('Ministerio/Depto/Instituc') }}</label>
            <select id="inputMinisterio" name="ministerio" class="form-control">
                @foreach ($ministerios as $ministerio)
                    <option value="{{ $ministerio['id'] }}"
                        {{ old('ministerio', $evento->ministerio_id) == $ministerio['id'] ? 'selected' : '' }}>
                        {{ $ministerio['nombre'] }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-4">
            <label for="inputtipo">{{ __('Tipo de Evento') }}</label>
            <select id="inputtipo" name="tipo" class="form-control">
                @foreach ($tipos as $tipo)
                    <option value="{{ $tipo['id'] }}"
                        {{ old('tipo_id', $evento->tipo_id) == $tipo['id'] ? 'selected' : '' }}>
                        {{ $tipo['nombre'] }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <!-- Fila 5: Parqueo, Banios y Encargado de Limpieza-->
    <div class="form-row">
        <div class="form-group col-md-3">
            <label for="parqueo">¿Requiere Parqueo?</label>
            <select class="form-control" id="parqueo" name="parqueo" required>
                <option value="0" {{ old('parqueo', isset($evento) && $evento->parqueo == 0 ? 'selected' : '') }}>
                    No</option>
                <option value="1" {{ old('parqueo', isset($evento) && $evento->parqueo == 1 ? 'selected' : '') }}>
                    Sí</option>
            </select>
        </div>
        <div class="form-group col-md-3">
            <label for="limpieza">¿Requiere Limpieza?</label>
            <select class="form-control" id="limpieza" name="limpieza" required>
                <option value="0"
                    {{ old('limpieza', isset($evento) && $evento->limpieza == 0 ? 'selected' : '') }}>No</option>
                <option value="1"
                    {{ old('limpieza', isset($evento) && $evento->limpieza == 1 ? 'selected' : '') }}>Sí</option>
            </select>
        </div>
        <div class="form-group col-md-3">
            <label for="banios">¿Requiere Baños?</label>
            <select class="form-control" id="banios" name="banios" required>
                <option value="0" {{ old('banios', isset($evento) && $evento->banios == 0 ? 'selected' : '') }}>No
                </option>
                <option value="1" {{ old('banios', isset($evento) && $evento->banios == 1 ? 'selected' : '') }}>Sí
                </option>
            </select>
        </div>
        <div class="form-group col-md-3">
            <label for="encargado">Encargado de Limpieza</label>
            <input type="text" class="form-control" id="encargado" name="encargado"
                value="{{ old('encargado', isset($evento) ? $evento->encargado : '') }}"
                placeholder="Nombre del Encargado">
        </div>
    </div>

    <!-- Fila 6: Cuenta Bancaria, Numero Cuenta y Precio -->
    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="Cuenta">{{ __('Cuenta Bancaria') }}</label>
            <select id="Cuenta" name="cuenta_id" class="form-control" onchange="updateAccountDetails()" required>
                <option value="">Seleccione una cuenta bancaria</option>
                @foreach ($cuentas as $cuenta)
                <option value="{{ $cuenta->id }}" 
                    {{ old('cuenta_id', $evento->cuenta_id) == $cuenta->id ? 'selected' : '' }}>
                    {{ $cuenta->nombre }}
                </option>   
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-4">
            <label for="nrocuenta">{{ __('Número de Cuenta') }}</label>
            <input type="text" id="nrocuenta" name="nrocuenta" class="form-control" readonly
            value="{{old('nrocuenta',$evento->cuenta->nrocuenta ?? '')}}">
        </div>
        <div class="form-group col-md-4">
            <label for="precio">{{ __('Precio') }}</label>
            <input type="number" id="precio" name="precio" class="form-control" step="0.01" 
            value="{{old('precio',$evento->precio)}}"required>
        </div>
    </div> 

    <!-- Fila 7: Descripción, Tipo de Evento y Precio -->
    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="inputDescripcion">{{ __('Detalles del Evento') }}</label>
            <textarea id="inputDescripcion" name="descripcion" class="form-control @error('descripcion') is-invalid @enderror"
                placeholder="{{ __('Descripción del Evento') }}" required>{{ old('descripcion', $evento->descripcion) }}</textarea>
            @error('descripcion')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        <div class="form-group col-md-6">
            <label for="estado">Estado</label>
            <select id="estado" name="estado" class="form-control">
                <option value="POR CONFIRMAR"
                    {{ old('estado', $evento->estado ?? 'POR CONFIRMAR') == 'POR CONFIRMAR' ? 'selected' : '' }}>
                    Por Confirmar
                </option>
                <option value="CONFIRMADO"
                    {{ old('estado', $evento->estado ?? 'POR CONFIRMAR') == 'CONFIRMADO' ? 'selected' : '' }}>
                    Confirmado
                </option>
                <option value="ANULADO"
                    {{ old('estado', $evento->estado ?? 'POR CONFIRMAR') == 'ANULADO' ? 'selected' : '' }}>
                    Anulado
                </option>
                <option value="REALIZADO"
                    {{ old('estado', $evento->estado ?? 'POR CONFIRMAR') == 'REALIZADO' ? 'selected' : '' }}>
                    Realizado
                </option>
            </select>
            @error('estado')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

    </div>


    <!-- Botones -->
    <div class="form-group text-right">
        <a class="btn btn-outline-secondary" href="{{ route('evento.index') }}">{{ __('Cancelar') }}</a>
        <button type="submit" class="btn btn-success">{{ __('Guardar') }}</button>
    </div>
</div>

<script>
    const clientes = @json($clientes); 
    const cuentas = @json($cuentas); 

    function updateClientDetails() {
        const clienteId = document.getElementById('Cliente').value;
        const cliente = clientes.find(c => c.id == clienteId);
        if (cliente) {
            document.getElementById('ci').value = cliente.ci || 'N/A';
            document.getElementById('celular').value = cliente.celular || 'N/A';
        } else {
            document.getElementById('ci').value = '';
            document.getElementById('celular').value = '';
        }
    }

    function updateAccountDetails() {
        const cuentaId = document.getElementById('Cuenta').value;
        const cuenta = cuentas.find(c => c.id == cuentaId);
        if (cuenta) {
            document.getElementById('nrocuenta').value = cuenta.nrocuenta || 'N/A';
        } else {
            document.getElementById('nrocuenta').value = '';
        }
    }
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputFechaInicio = document.getElementById('fechahora_ini');
        const inputFechaFin = document.getElementById('fechahora_fin');

        if (inputFechaInicio) {
            inputFechaInicio.addEventListener('change', function () {
                const fechaInicio = new Date(this.value);
                const fechaActual = new Date();
                fechaActual.setHours(0, 0, 0, 0); // Ignorar la hora, comparar solo fecha

                if (fechaInicio < fechaActual) {
                    alert('La fecha de inicio no puede ser una fecha pasada.');
                    this.value = ''; // Limpiar el campo para forzar al usuario a corregir
                }
            });
        }

        if (inputFechaFin) {
            inputFechaFin.addEventListener('change', function () {
                const fechaInicio = new Date(inputFechaInicio.value);
                const fechaFin = new Date(this.value);

                if (fechaFin < fechaInicio) {
                    alert('La fecha de finalización no puede ser anterior a la fecha de inicio.');
                    this.value = ''; // Limpiar el campo
                }
            });
        }
    });
</script>


