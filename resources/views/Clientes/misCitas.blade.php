@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/menuPrincipal.css') }}">

@php
    $ahora = \Carbon\Carbon::now();
    $citasActivas = $citas->filter(function ($cita) use ($ahora) {
        if (($cita->estado ?? 'confirmada') === 'cancelada') {
            return false;
        }

        return \Carbon\Carbon::parse($cita->fecha . ' ' . $cita->hora)->greaterThanOrEqualTo($ahora);
    });
    $citasPasadas = $citas->filter(function ($cita) use ($ahora) {
        if (($cita->estado ?? 'confirmada') === 'cancelada') {
            return false;
        }

        return \Carbon\Carbon::parse($cita->fecha . ' ' . $cita->hora)->lessThan($ahora);
    });
    $citasCanceladas = $citas->filter(fn ($cita) => ($cita->estado ?? 'confirmada') === 'cancelada');
    $mostrarNotificacionAlta = session('success');
    $mostrarNotificacionCancelacion = ($cancelacionesSinLeer ?? 0) > 0;
@endphp

<div class="dashboard-wrapper">
    <header class="main-header">
        <div class="header-left">
            <a href="{{ route('home') }}" class="brand-link">
                <img src="{{ asset('emoticonos/Logo DailyDates.png') }}" alt="Logo de DailyDates" class="brand-logo">
            </a>
        </div>

        <nav class="nav-tabs nav-tabs-centered">
            <a href="{{ route('home') }}" class="tab-item">Inicio</a>
            <a href="{{ route('mis-citas') }}" class="tab-item active">Mis citas</a>
            <a href="{{ route('favoritos.index') }}" class="tab-item">Favoritos</a>
            <a href="{{ route('home') }}#contacto" class="tab-item">Contáctanos</a>
        </nav>

        <div class="header-actions">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="session-btn session-btn-logout">Cerrar sesión</button>
            </form>
        </div>
    </header>

    <div class="toast-stack">
        @if($mostrarNotificacionAlta)
            <div class="toast-notification toast-success" data-auto-dismiss="true">
                <strong>Cita añadida</strong>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if($mostrarNotificacionCancelacion)
            <div class="toast-notification toast-error" data-auto-dismiss="true">
                <strong>Cita cancelada</strong>
                <p>Tienes {{ $cancelacionesSinLeer }} cita{{ $cancelacionesSinLeer === 1 ? '' : 's' }} cancelada{{ $cancelacionesSinLeer === 1 ? '' : 's' }} en el archivo.</p>
            </div>
        @endif
    </div>

    <main class="content-shell simple-page-shell">
        <section class="panel panel-wide">
            <span class="section-pill">Mis citas</span>
            <h1 class="hero-title">Tus reservas y archivo de cancelaciones</h1>
            <p class="hero-text">
                Aquí puedes ver tus citas activas y, en un apartado separado, las canceladas con el motivo indicado por el negocio.
            </p>
        </section>

        <section class="panel">
            @if($citas->isEmpty())
                <div class="empty-state">
                    <h3>Todavía no has creado ninguna cita</h3>
                    <p>Cuando reserves una cita desde un negocio, aparecerá aquí con todos sus datos.</p>
                </div>
            @else
                <div class="appointments-toggle">
                    <button type="button" class="appointments-toggle-btn active" data-target="activeAppointmentsPanel">
                        Citas activas
                    </button>
                    <button type="button" class="appointments-toggle-btn" data-target="pastAppointmentsPanel">
                        Citas pasadas
                    </button>
                    <button type="button" class="appointments-toggle-btn" data-target="cancelledAppointmentsPanel">
                        Citas canceladas
                    </button>
                </div>

                <div class="appointments-window active" id="activeAppointmentsPanel">
                    <div class="appointments-section-header">
                        <span class="section-pill">Citas activas</span>
                        <h2>Próximas citas</h2>
                    </div>

                    @if($citasActivas->isEmpty())
                        <div class="empty-state empty-state-inline">
                            <p>No tienes citas activas en este momento.</p>
                        </div>
                    @else
                        <div class="appointments-grid">
                            @foreach($citasActivas as $cita)
                                <article class="appointment-card">
                                    <span class="badge">{{ \Illuminate\Support\Str::title($cita->categoria_nombre ?? 'Sin categoría') }}</span>
                                    <h3>{{ $cita->empresa_nombre }}</h3>
                                    <p><i class="fas fa-calendar-day"></i> {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</p>
                                    <p><i class="fas fa-clock"></i> {{ \Carbon\Carbon::parse($cita->hora)->format('H:i') }}</p>
                                    <p><i class="fas fa-location-dot"></i> {{ $cita->ciudad }}, {{ $cita->direccion }}</p>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="appointments-window" id="pastAppointmentsPanel">
                    <div class="appointments-section-header">
                        <span class="section-pill">Citas pasadas</span>
                        <h2>Historial y valoraciones</h2>
                    </div>

                    @if($citasPasadas->isEmpty())
                        <div class="empty-state empty-state-inline">
                            <p>Aún no tienes citas pasadas.</p>
                        </div>
                    @else
                        <div class="appointments-grid">
                            @foreach($citasPasadas as $cita)
                                <article class="appointment-card">
                                    <span class="badge">{{ \Illuminate\Support\Str::title($cita->categoria_nombre ?? 'Sin categoría') }}</span>
                                    <h3>{{ $cita->empresa_nombre }}</h3>
                                    <p><i class="fas fa-calendar-day"></i> {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</p>
                                    <p><i class="fas fa-clock"></i> {{ \Carbon\Carbon::parse($cita->hora)->format('H:i') }}</p>
                                    <p><i class="fas fa-location-dot"></i> {{ $cita->ciudad }}, {{ $cita->direccion }}</p>

                                    <div class="rating-block">
                                        <p class="rating-label">Valoración (1 a 5 estrellas)</p>
                                        @if(!is_null($cita->valoracion))
                                            <p class="rating-result">
                                                @for($estrella = 1; $estrella <= 5; $estrella++)
                                                    <img
                                                        src="{{ asset('emoticonos/estrella.png') }}"
                                                        alt="Estrella"
                                                        class="rating-star-image {{ $cita->valoracion >= $estrella ? 'active' : 'inactive' }}"
                                                    >
                                                @endfor
                                                {{ (int) $cita->valoracion }}/5
                                            </p>
                                        @else
                                            <form method="POST" action="{{ route('citas.valorar') }}" class="rating-form">
                                                @csrf
                                                <input type="hidden" name="id_empresa" value="{{ $cita->id_Empresa }}">
                                                <input type="hidden" name="fecha" value="{{ \Carbon\Carbon::parse($cita->fecha)->format('Y-m-d') }}">
                                                <input type="hidden" name="hora" value="{{ \Carbon\Carbon::parse($cita->hora)->format('H:i') }}">
                                                <div class="rating-stars-input">
                                                    @for($estrella = 1; $estrella <= 5; $estrella++)
                                                        <button type="submit" name="valoracion" value="{{ $estrella }}" class="rating-star-btn" aria-label="Valorar con {{ $estrella }} estrella{{ $estrella === 1 ? '' : 's' }}">
                                                            <img src="{{ asset('emoticonos/estrella.png') }}" alt="Estrella {{ $estrella }}" class="rating-star-image active">
                                                        </button>
                                                    @endfor
                                                </div>
                                            </form>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="appointments-window" id="cancelledAppointmentsPanel">
                    <div class="appointments-section-header">
                        <span class="section-pill">Citas canceladas</span>
                        <h2>Archivo de cancelaciones</h2>
                    </div>

                    @if($citasCanceladas->isEmpty())
                        <div class="empty-state empty-state-inline">
                            <p>No tienes citas canceladas archivadas.</p>
                        </div>
                    @else
                        <div class="appointments-grid">
                            @foreach($citasCanceladas as $cita)
                                <article class="appointment-card">
                                    <form method="POST" action="{{ route('citas.descartar') }}" class="dismiss-cancelled-form">
                                        @csrf
                                        <input type="hidden" name="id_empresa" value="{{ $cita->id_Empresa }}">
                                        <input type="hidden" name="fecha" value="{{ \Carbon\Carbon::parse($cita->fecha)->format('Y-m-d') }}">
                                        <input type="hidden" name="hora" value="{{ \Carbon\Carbon::parse($cita->hora)->format('H:i') }}">
                                        <button type="submit" class="dismiss-cancelled-btn" aria-label="Descartar cita cancelada">
                                            <i class="fas fa-xmark"></i>
                                        </button>
                                    </form>
                                    <span class="badge">{{ \Illuminate\Support\Str::title($cita->categoria_nombre ?? 'Sin categoría') }}</span>
                                    <h3>{{ $cita->empresa_nombre }}</h3>
                                    <p><i class="fas fa-calendar-day"></i> {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</p>
                                    <p><i class="fas fa-clock"></i> {{ \Carbon\Carbon::parse($cita->hora)->format('H:i') }}</p>
                                    <p><i class="fas fa-location-dot"></i> {{ $cita->ciudad }}, {{ $cita->direccion }}</p>
                                    <p class="cancelled-text"><i class="fas fa-ban"></i> Cita cancelada por el negocio</p>
                                    <p class="cancelled-reason">{{ $cita->motivo_cancelacion }}</p>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </section>
    </main>
</div>

<script>
    const appointmentToggleButtons = document.querySelectorAll('.appointments-toggle-btn');
    const appointmentWindows = document.querySelectorAll('.appointments-window');
    const toasts = document.querySelectorAll('.toast-notification[data-auto-dismiss="true"]');

    if (appointmentToggleButtons.length > 0) {
        appointmentToggleButtons.forEach((button) => {
            button.addEventListener('click', function () {
                appointmentToggleButtons.forEach((item) => item.classList.remove('active'));
                appointmentWindows.forEach((panel) => panel.classList.remove('active'));
                button.classList.add('active');

                const targetPanel = document.getElementById(button.dataset.target);
                if (targetPanel) {
                    targetPanel.classList.add('active');
                }
            });
        });
    }

    if (toasts.length > 0) {
        toasts.forEach((toast, index) => {
            window.setTimeout(() => {
                toast.classList.add('toast-visible');
            }, 120 * index);

            window.setTimeout(() => {
                toast.classList.remove('toast-visible');
            }, 4200 + (index * 160));
        });
    }
</script>
@endsection
