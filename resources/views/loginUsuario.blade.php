@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/autenticacion.css') }}">

<div class="auth-container">
    <div class="auth-window">
        <div class="auth-left">
            <img src="{{ asset('emoticonos/Logo DailyDates.png') }}" alt="Logo de DailyDates" class="corp-logo-image">
        </div>
        <div class="auth-right">
            <div class="login-panel">
                <h2>Iniciar Sesión</h2>
                <p class="subtitle">Gestiona tus citas fácilmente</p>

                @if ($errors->any())
                    <div class="error-message">
                        {{ $errors->first('gmail') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group">
                        <label>Correo Electrónico</label>
                        <input type="email" name="gmail" value="{{ old('gmail') }}" placeholder="ejemplo@gmail.com" required>
                    </div>

                    <div class="form-group">
                        <label>Contraseña</label>
                        <input type="password" name="contrasenya" placeholder="********" required>
                    </div>

                    <button type="submit" class="btn-auth">Entrar</button>
                </form>

                <div class="footer-card">
                    <p>¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate aquí</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
