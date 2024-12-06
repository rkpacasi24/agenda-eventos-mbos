
<div class="container mt-4">

   <!-- Fila única 1: Encargado, CI y Celular -->
<div class="form-row">
    <div class="form-group col-md-4">
        <label for="Cliente">{{ __('Cliente') }}</label>
        <select id="Cliente" name="cliente_id" class="form-control" onchange="updateClientDetails()" required>
            <option value="">Seleccione un cliente</option>
            @foreach ($clientes as $cliente)
                <option value="{{ $cliente->id }}" {{ old('cliente_id', $requerimiento->cliente_id) == $cliente->id ? 'selected' : '' }}>
                    {{ $cliente->nombre }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-4">
        <label for="ci">{{ __('CI') }}</label>
        <input type="text" id="ci" name="ci" class="form-control" value="{{ optional($requerimiento->cliente)->ci }}" readonly>
    </div>
    <div class="form-group col-md-4">
        <label for="celular">{{ __('Celular') }}</label>
        <input type="text" id="celular" name="celular" class="form-control" value="{{ optional($requerimiento->cliente)->celular }}" readonly>
    </div>
</div>

    <!-- Fila 2: Fecha y hora del Prestamo -->
    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="fechahora_ini">Fecha y Hora de Inicio</label>
            <input type="datetime-local" class="form-control" id="fechahora_ini" name="fechahora_ini" 
                value="{{ old('fechahora_ini', isset($requerimiento) && $requerimiento->fechahora_ini ? $requerimiento->fechahora_ini->format('Y-m-d\TH:i') : '') }}" required>
        </div>
        <div class="form-group col-md-6">
            <label for="fechahora_fin">Fecha y Hora de Finalización</label>
            <input type="datetime-local" class="form-control" id="fechahora_fin" name="fechahora_fin" 
                value="{{ old('fechahora_fin', isset($requerimiento) && $requerimiento->fechahora_fin ? $requerimiento->fechahora_fin->format('Y-m-d\TH:i') : '') }}" required>
        </div>
    </div>

        
   
    <!-- Fila 3: Cuenta Bancaria, Numero Cuenta y Precio -->
    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="Cuenta">{{ __('Cuenta Bancaria') }}</label>
            <select id="Cuenta" name="cuenta_id" class="form-control" onchange="updateAccountDetails()" required>
                <option value="">Seleccione una cuenta bancaria</option>
                @foreach ($cuentas as $cuenta)
                    <option value="{{ $cuenta->id }}" {{ old('cuenta_id', $requerimiento->cuenta_id) == $cuenta->id ? 'selected' : '' }}>
                        {{ $cuenta->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-4">
            <label for="nrocuenta">{{ __('Número de Cuenta') }}</label>
            <input type="text" id="nrocuenta" name="nrocuenta" class="form-control" value="{{ optional($requerimiento->cuenta)->nrocuenta }}" readonly>
        </div>
        <div class="form-group col-md-4">
            <label for="precio">{{ __('Precio') }}</label>
            <input type="number" id="precio" name="precio" class="form-control" step="0.01" value="{{ old('precio', $requerimiento->precio) }}" required>
        </div>
    </div>  
    <!-- Fila 7: Descripción, Tipo de requerimiento y Precio -->
    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="inputDescripcion">{{ __('Detalles del requerimiento') }}</label>
            <textarea id="inputDescripcion" name="descripcion"
                class="form-control @error('descripcion') is-invalid @enderror"
                placeholder="{{ __('Descripción del requerimiento') }}">{{ old('descripcion', $requerimiento->descripcion) }}</textarea>
            @error('descripcion')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        <div class="form-group col-md-6">
            <label for="estado">Estado</label>
            <select id="estado" name="estado" class="form-control">
                <option value="POR CONFIRMAR" {{ old('estado', $requerimiento->estado ?? 'POR CONFIRMAR') == 'POR CONFIRMAR' ? 'selected' : '' }}>
                    Por Confirmar
                </option>
                <option value="CONFIRMADO" {{ old('estado', $requerimiento->estado ?? 'POR CONFIRMAR') == 'CONFIRMADO' ? 'selected' : '' }}>
                    Confirmado
                </option>
                <option value="ANULADO" {{ old('estado', $requerimiento->estado ?? 'POR CONFIRMAR') == 'ANULADO' ? 'selected' : '' }}>
                    Anulado
                </option>
                <option value="REALIZADO" {{ old('estado', $requerimiento->estado ?? 'POR CONFIRMAR') == 'REALIZADO' ? 'selected' : '' }}>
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
