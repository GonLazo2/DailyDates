@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/seleccionUsuario.css') }}">

<div class="selection-container">
    <div class="selection-window">
        
        <div class="image-header">
            <img src="{{ asset('emoticonos/Logo DailyDates.png') }}" alt="Logo de DailyDates" class="header-img">
        </div>

        <h2>¿Cómo quieres unirte a DailyDates?</h2>
        <p class="subtitle">Selecciona el perfil que mejor se adapte a tus necesidades</p>

        <div class="cards-wrapper">
            <a href="{{ route('registro.comun', ['tipo' => 'cliente']) }}" class="role-card">
                <div class="icon-box">
                    <img src="{{ asset('emoticonos/cliente.jpg') }}" alt="Perfil cliente" class="role-icon-image">
                </div>
                <h3>Cliente</h3>
                <p>Busca servicios cerca de ti y gestiona tus citas en segundos.</p>
                <span class="btn-select">Elegir</span>
            </a>

            <a href="{{ route('registro.comun', ['tipo' => 'empresario']) }}" class="role-card">
                <div class="icon-box">
                    <img src="{{ asset('emoticonos/empresario.jpg') }}" alt="Perfil empresario" class="role-icon-image">
                </div>
                <h3>Empresario</h3>
                <p>Registra tu negocio, organiza tu agenda y llega a más clientes.</p>
                <span class="btn-select">Elegir</span>
            </a>
        </div>
    </div>
</div>
@endsection
