@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/autenticacion.css') }}">

<div class="auth-container">
    <div class="auth-window">
        <div class="auth-left">
            <img src="{{ asset('emoticonos/Logo DailyDates.png') }}" alt="Logo de DailyDates" class="corp-logo-image">
        </div>
        <div class="auth-right">
            <div class="register-panel">
                <h2>Crear Cuenta</h2>
                <p class="subtitle">Perfil de {{ ucfirst($role) }}</p>

                @if ($errors->any())
                    <div class="error-message">
                        @foreach ($errors->all() as $error)
                            <p style="margin:0;">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('registro.store') }}">
                    @csrf
                    <input type="hidden" name="role" value="{{ $role }}">

                    <div class="form-row">
                        <div class="form-group">
                            <label>Nombre</label>
                            <input type="text" name="nombre" value="{{ old('nombre') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Apellidos</label>
                            <input type="text" name="apellidos" value="{{ old('apellidos') }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Gmail</label>
                        <input type="email" name="gmail" value="{{ old('gmail') }}" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Contraseña</label>
                            <input
                                type="password"
                                name="contrasenya"
                                minlength="8"
                                pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{8,}$"
                                title="Mínimo 8 caracteres, con mayúscula, minúscula, número y símbolo."
                                required
                            >
                        </div>
                        <div class="form-group">
                            <label>Confirmar</label>
                            <input type="password" name="contrasenya_confirmation" required>
                        </div>
                    </div>
                    <p class="subtitle" style="margin-top: -6px; margin-bottom: 12px;">
                        La contraseña debe tener mínimo 8 caracteres e incluir mayúsculas, minúsculas, números y símbolos.
                    </p>

                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" value="{{ old('telefono') }}" required>
                    </div>

                    <button type="submit" class="btn-auth">Finalizar Registro</button>
                </form>

                <div class="footer-card">
                    <p>¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
