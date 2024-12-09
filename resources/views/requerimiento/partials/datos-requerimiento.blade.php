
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
                <option value="POR CONFIRMAR"
                    {{ old('estado', $requerimiento->estado ?? 'POR CONFIRMAR') == 'POR CONFIRMAR' ? 'selected' : '' }}>
                    POR CONFIRMAR
                </option>
                <option value="CONFIRMADO"
                    {{ old('estado', $requerimiento->estado ?? 'POR CONFIRMAR') == 'CONFIRMADO' ? 'selected' : '' }}>
                    CONFIRMADO
                </option>
                <option value="ANULADO"
                    {{ old('estado', $requerimiento->estado ?? 'POR CONFIRMAR') == 'ANULADO' ? 'selected' : '' }}>
                    ANULADO
                </option>
                <option value="REALIZADO"
                    {{ old('estado', $requerimiento->estado ?? 'POR CONFIRMAR') == 'REALIZADO' ? 'selected' : '' }}>
                    REALIZADO
                </option>
                <option value="REALIZADO CON OBS"
                    {{ old('estado', $requerimiento->estado ?? 'POR CONFIRMAR') == 'REALIZADO CON OBS' ? 'selected' : '' }}>
                    REALIZADO CON OBS
                </option>
            </select>
            @error('estado')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div
        class="row seccion-devolucion {{isset($requerimiento->estado)? (in_array($requerimiento->estado, ['REALIZADO', 'REALIZADO CON OBS'])?'':'d-none '):'d-none '}}">
        <div class="form-group col-md-12">
            <label for="fechahora_devolucion">Fecha y Hora devolución</label>
            <input type="datetime-local" class="form-control" id="fechahora_devolucion" name="fechahora_devolucion"
                   value="{{ isset($requerimiento->fechahora_devolucion) ? $requerimiento->fechahora_devolucion->format('Y-m-d\TH:i') : date('Y-m-d\TH:i') }}">
        </div>
        <div class="form-group col-12">
            <label for="descripcion_devolucion">{{ __('Descripción devolución') }}</label>
            <textarea id="descripcion_devolucion" name="descripcion_devolucion"
                      class="form-control @error('descripcion_devolucion') is-invalid @enderror"
                      placeholder="{{ __('Descripción de la devolución') }}">{{ old('descripcion_devolucion', $requerimiento->descripcion_devolucion) }}</textarea>
            @error('descripcion_devolucion')
            <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
        
    </div>
</div>