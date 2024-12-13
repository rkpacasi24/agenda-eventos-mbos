<div class="container mt-4">
    <!-- Fila única: Nombre, Email y Rol -->
    <div class="form-row">
        <!-- Campo Nombre -->
        <div class="form-group col-md-4">
            <label for="inputNombre">{{ __('Nombre') }}</label>
            <input type="text" id="inputNombre" name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $user->name ?? '') }}" placeholder="{{ __('Nombre del Usuario') }}" required>
            @error('name')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Campo Email -->
        <div class="form-group col-md-4">
            <label for="inputEmail">{{ __('Correo Electrónico') }}</label>
            <input type="email" id="inputEmail" name="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $user->email ?? '') }}" placeholder="{{ __('Correo Electrónico') }}" required>
            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Campo Rol -->
        <div class="form-group col-md-4">
            <label for="inputRol">{{ __('Rol') }}</label>
            <select id="inputRol" name="rol_id" class="form-control @error('rol_id') is-invalid @enderror" required>
                <option value="" disabled>{{ __('Seleccione un rol') }}</option>
                @foreach($rols as $rol)
                    <option value="{{ $rol->id }}" 
                        {{ (old('rol_id', $user->rol_id ?? '') == $rol->id) ? 'selected' : '' }}>
                        {{ $rol->nombre }}
                    </option>
                @endforeach
            </select>
            @error('rol_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <!-- Fila única: Contraseña y Confirmar Contraseña -->
    <div class="form-row">
        <!-- Campo Contraseña -->
        <div class="form-group col-md-6">
            <label for="inputPassword">{{ __('Contraseña') }}</label>
            <input type="password" id="inputPassword" name="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="{{ __('Dejar en blanco para mantener la misma contraseña') }}">
            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Campo Confirmar Contraseña -->
        <div class="form-group col-md-6">
            <label for="inputPasswordConfirmation">{{ __('Confirmar Contraseña') }}</label>
            <input type="password" id="inputPasswordConfirmation" name="password_confirmation"
                class="form-control @error('password_confirmation') is-invalid @enderror"
                placeholder="{{ __('Reingrese la contraseña') }}">
            @error('password_confirmation')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    <!-- Botones -->
    <div class="form-group text-right">
        <a class="btn btn-outline-secondary" href="{{ route('user.index') }}">{{ __('Cancelar') }}</a>
        <button type="submit" class="btn btn-success">{{ __('Guardar') }}</button>
    </div>
</div>
