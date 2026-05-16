@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/menuPrincipal.css') }}">

<div class="dashboard-wrapper">
    <header class="main-header">
        <div class="header-left">
            <a href="{{ route('dashboard') }}" class="brand-link">
                <img src="{{ asset('emoticonos/Logo DailyDates.png') }}" alt="Logo de DailyDates" class="brand-logo">
            </a>
        </div>

        <nav class="nav-tabs">
            <a href="{{ route('dashboard') }}" class="tab-item">Inicio</a>
            <a href="{{ route('empresario.calendario') }}" class="tab-item active">Calendario</a>
            <a href="{{ route('dashboard') }}#ayuda" class="tab-item">Ayuda</a>
        </nav>

        <div class="header-actions">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="session-btn session-btn-logout">Cerrar sesión</button>
            </form>
        </div>
    </header>

    <main class="content-shell simple-page-shell">
        @if(session('success'))
            <section class="panel">
                <div class="alert alert-success">{{ session('success') }}</div>
            </section>
        @endif

        @if($errors->any())
            <section class="panel">
                <div class="alert alert-error">{{ $errors->first() }}</div>
            </section>
        @endif

        <section class="panel">
            <span class="section-pill">Calendario</span>
            <h1 class="hero-title">Agenda de citas</h1>
            <p class="hero-text">
                El calendario se abre con el día de hoy y puedes cambiar de negocio desde el selector superior para revisar las citas de cada establecimiento.
            </p>
        </section>

        <section class="panel">
            <form method="GET" action="{{ route('empresario.calendario') }}" class="calendar-filters">
                <div class="form-group">
                    <label for="empresa">Negocio</label>
                    <select name="empresa" id="empresa">
                        <option value="all" {{ $empresaSeleccionada === 'all' ? 'selected' : '' }}>Todos mis negocios</option>
                        @foreach($empresas as $empresa)
                            <option value="{{ $empresa->id_Empresa }}" {{ (string) $empresaSeleccionada === (string) $empresa->id_Empresa ? 'selected' : '' }}>
                                {{ $empresa->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="fecha">Día</label>
                    <input type="date" name="fecha" id="fecha" value="{{ $fechaSeleccionada->toDateString() }}">
                </div>

                <button type="submit" class="btn-auth calendar-submit">Actualizar vista</button>
            </form>
        </section>

        <section class="calendar-layout">
            <aside class="panel calendar-sidebar">
                <span class="section-pill">Citas del día</span>
                <h2>{{ $fechaSeleccionada->format('d/m/Y') }}</h2>

                @if($citasDelDia->isEmpty())
                    <div class="empty-state">
                        <h3>No hay citas para este día</h3>
                        <p>Prueba con otra fecha o cambia el negocio desde el selector.</p>
                    </div>
                @else
                    <div class="day-appointments">
                        @foreach($citasDelDia as $cita)
                            <article class="appointment-card appointment-card-compact">
                                <span class="badge">{{ \Illuminate\Support\Str::title($cita->categoria_nombre ?? 'Sin categoría') }}</span>
                                <h3>{{ $cita->empresa_nombre }}</h3>
                                <p><i class="fas fa-clock"></i> {{ \Carbon\Carbon::parse($cita->hora)->format('H:i') }}</p>
                                <p><i class="fas fa-user"></i> {{ trim($cita->cliente_nombre . ' ' . ($cita->cliente_apellidos ?? '')) }}</p>
                                @if(($cita->estado ?? 'confirmada') === 'cancelada')
                                    <p class="cancelled-text"><i class="fas fa-ban"></i> Cita cancelada</p>
                                    <p class="cancelled-reason">{{ $cita->motivo_cancelacion }}</p>
                                @else
                                    <button
                                        type="button"
                                        class="btn-cancel-cita"
                                        data-empresa-id="{{ $cita->id_Empresa }}"
                                        data-usuario-id="{{ $cita->id_Usuario }}"
                                        data-fecha="{{ \Carbon\Carbon::parse($cita->fecha)->format('Y-m-d') }}"
                                        data-hora="{{ \Carbon\Carbon::parse($cita->hora)->format('H:i') }}"
                                        data-negocio="{{ $cita->empresa_nombre }}"
                                        data-cliente="{{ trim($cita->cliente_nombre . ' ' . ($cita->cliente_apellidos ?? '')) }}"
                                    >
                                        Cancelar cita
                                    </button>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif
            </aside>

            <section class="panel calendar-main">
                <div class="calendar-header">
                    <div>
                        <span class="section-pill">Mes visible</span>
                        <h2>{{ $fechaSeleccionada->translatedFormat('F Y') }}</h2>
                    </div>
                    <p class="hero-text">Hoy: {{ now()->format('d/m/Y') }}</p>
                </div>

                <div class="calendar-grid calendar-grid-labels">
                    <span>Lun</span>
                    <span>Mar</span>
                    <span>Mié</span>
                    <span>Jue</span>
                    <span>Vie</span>
                    <span>Sáb</span>
                    <span>Dom</span>
                </div>

                <div class="calendar-grid calendar-grid-days">
                    @foreach($calendarDays as $day)
                        <a
                            href="{{ route('empresario.calendario', ['empresa' => $empresaSeleccionada, 'fecha' => $day['date']]) }}"
                            class="calendar-day {{ $day['isCurrentMonth'] ? '' : 'calendar-day-muted' }} {{ $day['isToday'] ? 'calendar-day-today' : '' }} {{ $day['isSelected'] ? 'calendar-day-selected' : '' }}"
                        >
                            <span>{{ $day['day'] }}</span>
                            @if($day['hasAppointments'])
                                <small class="calendar-dot"></small>
                            @endif
                        </a>
                    @endforeach
                </div>
            </section>
        </section>
    </main>
</div>

<div id="cancelAppointmentModal" class="modal-overlay">
    <div class="modal-window modal-window-small">
        <div class="modal-header">
            <h2>Cancelar cita</h2>
            <button type="button" class="close-btn" id="closeCancelAppointmentModal">&times;</button>
        </div>

        <div class="modal-body">
            <form method="POST" action="{{ route('citas.cancelar') }}" id="cancelAppointmentForm">
                @csrf
                <input type="hidden" name="id_empresa" id="cancelEmpresaId">
                <input type="hidden" name="id_usuario" id="cancelUsuarioId">
                <input type="hidden" name="fecha" id="cancelFecha">
                <input type="hidden" name="hora" id="cancelHora">
                <input type="hidden" name="empresa_filtro" value="{{ $empresaSeleccionada }}">
                <input type="hidden" name="fecha_filtro" value="{{ $fechaSeleccionada->toDateString() }}">

                <div class="appointment-summary appointment-summary-single">
                    <div class="summary-block">
                        <span class="summary-label">Cita seleccionada</span>
                        <strong id="cancelAppointmentTitle">Negocio</strong>
                        <p class="hours-placeholder" id="cancelAppointmentSubtitle">Cliente</p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="motivo_cancelacion">Motivo</label>
                    <textarea name="motivo_cancelacion" id="motivo_cancelacion" rows="4" required></textarea>
                </div>

                <button type="submit" class="btn-auth btn-cancel-submit">Confirmar cancelación</button>
            </form>
        </div>
    </div>
</div>

<script>
    const cancelButtons = document.querySelectorAll('.btn-cancel-cita');
    const cancelAppointmentModal = document.getElementById('cancelAppointmentModal');
    const closeCancelAppointmentModal = document.getElementById('closeCancelAppointmentModal');
    const cancelEmpresaId = document.getElementById('cancelEmpresaId');
    const cancelUsuarioId = document.getElementById('cancelUsuarioId');
    const cancelFecha = document.getElementById('cancelFecha');
    const cancelHora = document.getElementById('cancelHora');
    const cancelAppointmentTitle = document.getElementById('cancelAppointmentTitle');
    const cancelAppointmentSubtitle = document.getElementById('cancelAppointmentSubtitle');

    if (cancelButtons.length > 0 && cancelAppointmentModal) {
        cancelButtons.forEach((button) => {
            button.addEventListener('click', function () {
                cancelEmpresaId.value = button.dataset.empresaId;
                cancelUsuarioId.value = button.dataset.usuarioId;
                cancelFecha.value = button.dataset.fecha;
                cancelHora.value = button.dataset.hora;
                cancelAppointmentTitle.textContent = button.dataset.negocio + ' - ' + button.dataset.hora;
                cancelAppointmentSubtitle.textContent = button.dataset.cliente;
                cancelAppointmentModal.style.display = 'flex';
            });
        });
    }

    if (closeCancelAppointmentModal && cancelAppointmentModal) {
        closeCancelAppointmentModal.addEventListener('click', function () {
            cancelAppointmentModal.style.display = 'none';
        });

        cancelAppointmentModal.addEventListener('click', function (event) {
            if (event.target === cancelAppointmentModal) {
                cancelAppointmentModal.style.display = 'none';
            }
        });
    }
</script>
@endsection
