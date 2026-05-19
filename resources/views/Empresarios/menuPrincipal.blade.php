@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/menuPrincipal.css') }}">
@php
    $diasSemana = [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        7 => 'Domingo',
    ];
    $opcionesHorario = collect(range(0, 47))
        ->map(fn ($indice) => sprintf('%02d:%02d', intdiv($indice, 2), $indice % 2 === 0 ? 0 : 30))
        ->all();
    $tramosHorarioCreacion = \App\Support\HorarioEmpresa::parseRanges(old('Horario'));
    $createHorarioInicio1 = $tramosHorarioCreacion[0]['inicio'] ?? '09:00';
    $createHorarioFin1 = $tramosHorarioCreacion[0]['fin'] ?? '14:00';
    $createHorarioInicio2 = $tramosHorarioCreacion[1]['inicio'] ?? '16:00';
    $createHorarioFin2 = $tramosHorarioCreacion[1]['fin'] ?? '20:00';
    $createJornadaPartida = count($tramosHorarioCreacion) === 2;
@endphp

<div class="dashboard-wrapper">
    <header class="main-header">
        <div class="header-left">
            <a href="{{ route('dashboard') }}" class="brand-link">
                <img src="{{ asset('emoticonos/Logo DailyDates.png') }}" alt="Logo de DailyDates" class="brand-logo">
            </a>
        </div>

        <nav class="nav-tabs">
            <a href="{{ route('dashboard') }}" class="tab-item active">Inicio</a>
            <a href="{{ route('empresario.calendario') }}" class="tab-item">Calendario</a>
            <a href="#ayuda" class="tab-item">Ayuda</a>
        </nav>

        <div class="header-actions">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="session-btn session-btn-logout">Cerrar sesión</button>
            </form>
        </div>
    </header>

    <main class="content-shell simple-page-shell">
        <section class="main-panel">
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

            <section class="panel" id="mis-negocios">
            <div class="search-container">
                <span class="section-pill">Mis negocios</span>
                <p class="section-subtitle">
                    Gestiona tus establecimientos y mantén actualizado su horario y categoría.
                </p>
            </div>

            <div class="categories-container">
                <button type="button" class="business-create-btn centered-last" onclick="openModal()">
                    <i class="fas fa-plus-circle"></i>
                    <span>Registrar nueva empresa</span>
                </button>
            </div>

            <div class="my-businesses-section" style="margin-top: 30px; width: 100%;">
                @if($empresas->isEmpty())
                    <div class="empty-state">
                        <h3>Aún no tienes empresas registradas</h3>
                        <p>Cuando añadas tu primer negocio aparecerá aquí y también en el selector del calendario.</p>
                    </div>
                @else
                    <div class="empresas-grid">
                        @foreach($empresas as $empresa)
                            @php
                                $diasEmpresa = collect($empresa->dias_apertura ?? [1, 2, 3, 4, 5, 6, 7])
                                    ->map(fn ($dia) => (int) $dia)
                                    ->filter(fn ($dia) => isset($diasSemana[$dia]))
                                    ->unique()
                                    ->sort()
                                    ->values();
                                $diasEmpresaTexto = $diasEmpresa->map(fn ($dia) => $diasSemana[$dia])->implode(', ');
                            @endphp
                            @php
                                $fotosEmpresa = $empresa->galeria_fotos;
                            @endphp
                            <article class="business-card">
                                <div class="business-image">
                                    @if(!empty($fotosEmpresa))
                                        <div class="business-carousel" data-carousel>
                                            <div class="business-carousel-track">
                                                @foreach($fotosEmpresa as $indiceFoto => $fotoEmpresa)
                                                    <img
                                                        src="{{ asset('img/empresas/' . $fotoEmpresa) }}"
                                                        alt="{{ $empresa->nombre }} - imagen {{ $indiceFoto + 1 }}"
                                                        class="business-carousel-image"
                                                    >
                                                @endforeach
                                            </div>
                                            @if(count($fotosEmpresa) > 1)
                                                <button type="button" class="carousel-nav carousel-nav-prev" data-carousel-prev aria-label="Imagen anterior">&lsaquo;</button>
                                                <button type="button" class="carousel-nav carousel-nav-next" data-carousel-next aria-label="Imagen siguiente">&rsaquo;</button>
                                            @endif
                                        </div>
                                    @else
                                        <div class="placeholder-img">
                                            <i class="fas fa-building"></i>
                                        </div>
                                    @endif
                                </div>

                                <div class="business-info">
                                    <span class="badge">{{ \Illuminate\Support\Str::title($empresa->categoria->nombre ?? 'General') }}</span>
                                    <h3>{{ $empresa->nombre }}</h3>
                                    <p><i class="fas fa-map-marker-alt"></i> {{ $empresa->ciudad }}, {{ $empresa->direccion }}</p>
                                    <p><i class="fas fa-clock"></i> {{ $empresa->Horario }}</p>
                                    <p><i class="fas fa-calendar-week"></i> Días: {{ $diasEmpresaTexto }}</p>
                                    <p><i class="fas fa-users"></i> Máx. citas por hora: {{ max(1, (int) ($empresa->max_citas_simultaneas ?? 1)) }}</p>
                                    @if(!empty($empresa->vacaciones_desde) && !empty($empresa->vacaciones_hasta))
                                        <p><i class="fas fa-umbrella-beach"></i> Vacaciones: {{ \Carbon\Carbon::parse($empresa->vacaciones_desde)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($empresa->vacaciones_hasta)->format('d/m/Y') }}</p>
                                    @endif
                                    @if(!empty($empresa->desactivada))
                                        <p class="cancelled-text"><i class="fas fa-ban"></i> Negocio desactivado</p>
                                    @endif

                                    <div class="business-actions-wrap">
                                        <button type="button" class="business-options-btn" data-target="options-{{ $empresa->id_Empresa }}">
                                            <img src="{{ asset('emoticonos/opciones.png') }}" alt="Opciones">
                                            Más opciones
                                        </button>

                                        <div class="bubble-menu" id="options-{{ $empresa->id_Empresa }}">
                                            <button
                                                type="button"
                                                class="bubble-action"
                                                data-open-modal="editBusinessModal"
                                                data-id="{{ $empresa->id_Empresa }}"
                                                data-nombre="{{ $empresa->nombre }}"
                                                data-cif="{{ $empresa->CIF }}"
                                                data-ciudad="{{ $empresa->ciudad }}"
                                                data-direccion="{{ $empresa->direccion }}"
                                                data-horario="{{ $empresa->Horario }}"
                                                data-categoria="{{ $empresa->id_categoria }}"
                                                data-dias-apertura="{{ $diasEmpresa->implode(',') }}"
                                                data-max-citas="{{ max(1, (int) ($empresa->max_citas_simultaneas ?? 1)) }}"
                                                data-fotos="{{ e(json_encode($fotosEmpresa)) }}"
                                            >
                                                <img src="{{ asset('emoticonos/editar.png') }}" alt="Editar">
                                                <span>Editar</span>
                                            </button>

                                            <button
                                                type="button"
                                                class="bubble-action"
                                                data-open-modal="vacationsBusinessModal"
                                                data-id="{{ $empresa->id_Empresa }}"
                                                data-nombre="{{ $empresa->nombre }}"
                                                data-vacaciones-desde="{{ optional($empresa->vacaciones_desde)->format('Y-m-d') }}"
                                                data-vacaciones-hasta="{{ optional($empresa->vacaciones_hasta)->format('Y-m-d') }}"
                                            >
                                                <img src="{{ asset('emoticonos/vacaciones.png') }}" alt="Vacaciones">
                                                <span>Vacaciones</span>
                                            </button>

                                            <form method="POST" action="{{ route('empresa.toggle-desactivacion', $empresa) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="bubble-action bubble-action-submit">
                                                    <img src="{{ asset('emoticonos/desactivar.png') }}" alt="Desactivar" class="bubble-action-icon-large">
                                                    <span>{{ $empresa->desactivada ? 'Activar' : 'Desactivar' }}</span>
                                                </button>
                                            </form>

                                            <button
                                                type="button"
                                                class="bubble-action bubble-action-danger"
                                                data-open-modal="deleteBusinessModal"
                                                data-id="{{ $empresa->id_Empresa }}"
                                                data-nombre="{{ $empresa->nombre }}"
                                            >
                                                <img src="{{ asset('emoticonos/eliminar.png') }}" alt="Eliminar">
                                                <span>Eliminar</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
            </section>

            <div class="section-divider"></div>

            <section class="panel" id="ayuda">
                <span class="section-pill">Ayuda</span>
                <h2 class="section-title">Preguntas frecuentes</h2>
                <div class="faq-accordion">
                    <details class="faq-item">
                        <summary>¿Como cancelo una cita de un cliente?</summary>
                        <p>Desde Calendario, abre la cita y pulsa cancelar indicando el motivo.</p>
                    </details>
                    <details class="faq-item">
                        <summary>¿Puedo pausar temporalmente mi negocio?</summary>
                        <p>Si, en Mas opciones puedes desactivar el negocio y volver a activarlo cuando quieras.</p>
                    </details>
                    <details class="faq-item">
                        <summary>¿Como configuro vacaciones?</summary>
                        <p>En Mas opciones, entra en Vacaciones y selecciona fechas de inicio y fin.</p>
                    </details>
                </div>
            </section>
        </section>
    </main>
</div>

<div id="businessModal" class="modal-overlay" style="display: none;">
    <div class="modal-window">
        <div class="modal-header">
            <h2 style="margin: 0; font-size: 1.4rem;">Datos del negocio</h2>
            <button class="close-btn" onclick="closeModal()">&times;</button>
        </div>
        <div class="modal-body">
            <form method="POST" action="{{ route('empresa.store') }}" enctype="multipart/form-data" id="businessCreateForm">
                @csrf

                <div class="form-group">
                    <label>Nombre de la empresa</label>
                    <input type="text" name="nombre" required placeholder="Ej. Taller Central">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>CIF</label>
                        <input
                            type="text"
                            name="CIF"
                            required
                            placeholder="A12345678"
                            pattern="^[A-Za-z][0-9]{8}$"
                            title="Debe tener 1 letra y 8 dígitos, por ejemplo: A12345678."
                        >
                    </div>
                    <div class="form-group">
                        <label>Ciudad</label>
                        <input type="text" name="ciudad" required placeholder="Valencia">
                    </div>
                </div>

                <div class="form-group">
                    <label>Dirección</label>
                    <input type="text" name="direccion" required placeholder="Calle Mayor, 15">
                </div>

                <div class="form-group schedule-group">
                    <label>Tipo de jornada</label>
                    <label class="day-option schedule-mode-option">
                        <input type="checkbox" id="create_jornada_partida" @checked($createJornadaPartida)>
                        <span>Jornada partida (dos tramos)</span>
                    </label>
                </div>

                <div class="form-group schedule-group" id="create_jornada_completa_fields">
                    <label>Horario (jornada completa)</label>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Desde</label>
                            <select id="create_horario_inicio_1" class="form-control">
                                @foreach($opcionesHorario as $hora)
                                    <option value="{{ $hora }}" @selected($hora === $createHorarioInicio1)>{{ $hora }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Hasta</label>
                            <select id="create_horario_fin_1" class="form-control">
                                @foreach($opcionesHorario as $hora)
                                    <option value="{{ $hora }}" @selected($hora === $createHorarioFin1)>{{ $hora }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group schedule-group" id="create_jornada_partida_fields">
                    <label>Horario (jornada partida)</label>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Primer tramo desde</label>
                            <select id="create_horario_inicio_2a" class="form-control">
                                @foreach($opcionesHorario as $hora)
                                    <option value="{{ $hora }}" @selected($hora === $createHorarioInicio1)>{{ $hora }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Primer tramo hasta</label>
                            <select id="create_horario_fin_2a" class="form-control">
                                @foreach($opcionesHorario as $hora)
                                    <option value="{{ $hora }}" @selected($hora === $createHorarioFin1)>{{ $hora }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Segundo tramo desde</label>
                            <select id="create_horario_inicio_2b" class="form-control">
                                @foreach($opcionesHorario as $hora)
                                    <option value="{{ $hora }}" @selected($hora === $createHorarioInicio2)>{{ $hora }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Segundo tramo hasta</label>
                            <select id="create_horario_fin_2b" class="form-control">
                                @foreach($opcionesHorario as $hora)
                                    <option value="{{ $hora }}" @selected($hora === $createHorarioFin2)>{{ $hora }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="Horario" id="create_horario" value="{{ old('Horario') }}">
                <p class="horario-error" id="create_horario_error" aria-live="polite">
                    @error('Horario'){{ $message }}@enderror
                </p>

                <div class="form-group">
                    <label>Días con citas</label>
                    <details class="days-dropdown" open>
                        <summary>Selecciona los días de apertura</summary>
                        <div class="days-options">
                            @php
                                $diasAperturaSeleccionados = collect(old('dias_apertura', [1, 2, 3, 4, 5]))
                                    ->map(fn ($dia) => (int) $dia)
                                    ->all();
                            @endphp
                            @foreach($diasSemana as $numeroDia => $nombreDia)
                                <label class="day-option">
                                    <input
                                        type="checkbox"
                                        name="dias_apertura[]"
                                        value="{{ $numeroDia }}"
                                        @checked(in_array($numeroDia, $diasAperturaSeleccionados, true))
                                    >
                                    <span>{{ $nombreDia }}</span>
                                </label>
                            @endforeach
                        </div>
                    </details>
                </div>

                <div class="form-group">
                    <label>Máximo de citas simultáneas</label>
                    <input type="number" name="max_citas_simultaneas" min="1" max="50" value="1" required>
                </div>

                <div class="form-group">
                    <label>Categoría</label>
                    <select name="id_categoria" required class="form-control">
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id_Categoria }}">{{ \Illuminate\Support\Str::title($categoria->nombre) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Fotos de la empresa (máximo 5)</label>
                    <input type="file" name="fotos_empresa[]" accept="image/*" multiple>
                </div>

                <button type="submit" class="btn-auth">Guardar empresa</button>
            </form>
        </div>
    </div>
</div>

<div id="editBusinessModal" class="modal-overlay">
    <div class="modal-window">
        <div class="modal-header">
            <h2>Editar negocio</h2>
            <button type="button" class="close-btn" data-close-modal="editBusinessModal">&times;</button>
        </div>
        <div class="modal-body">
            <form method="POST" action="" id="editBusinessForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nombre de la empresa</label>
                    <input type="text" name="nombre" id="edit_nombre" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>CIF</label>
                        <input
                            type="text"
                            name="CIF"
                            id="edit_cif"
                            required
                            pattern="^[A-Za-z][0-9]{8}$"
                            title="Debe tener 1 letra y 8 dígitos, por ejemplo: A12345678."
                        >
                    </div>
                    <div class="form-group">
                        <label>Ciudad</label>
                        <input type="text" name="ciudad" id="edit_ciudad" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Dirección</label>
                    <input type="text" name="direccion" id="edit_direccion" required>
                </div>

                <div class="form-group schedule-group">
                    <label>Tipo de jornada</label>
                    <label class="day-option schedule-mode-option">
                        <input type="checkbox" id="edit_jornada_partida">
                        <span>Jornada partida (dos tramos)</span>
                    </label>
                </div>

                <div class="form-group schedule-group" id="edit_jornada_completa_fields">
                    <label>Horario (jornada completa)</label>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Desde</label>
                            <select id="edit_horario_inicio_1" class="form-control">
                                @foreach($opcionesHorario as $hora)
                                    <option value="{{ $hora }}">{{ $hora }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Hasta</label>
                            <select id="edit_horario_fin_1" class="form-control">
                                @foreach($opcionesHorario as $hora)
                                    <option value="{{ $hora }}">{{ $hora }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group schedule-group" id="edit_jornada_partida_fields">
                    <label>Horario (jornada partida)</label>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Primer tramo desde</label>
                            <select id="edit_horario_inicio_2a" class="form-control">
                                @foreach($opcionesHorario as $hora)
                                    <option value="{{ $hora }}">{{ $hora }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Primer tramo hasta</label>
                            <select id="edit_horario_fin_2a" class="form-control">
                                @foreach($opcionesHorario as $hora)
                                    <option value="{{ $hora }}">{{ $hora }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Segundo tramo desde</label>
                            <select id="edit_horario_inicio_2b" class="form-control">
                                @foreach($opcionesHorario as $hora)
                                    <option value="{{ $hora }}">{{ $hora }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Segundo tramo hasta</label>
                            <select id="edit_horario_fin_2b" class="form-control">
                                @foreach($opcionesHorario as $hora)
                                    <option value="{{ $hora }}">{{ $hora }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="Horario" id="edit_horario" required>
                <p class="horario-error" id="edit_horario_error" aria-live="polite"></p>

                <div class="form-group">
                    <label>Días con citas</label>
                    <details class="days-dropdown" open>
                        <summary>Selecciona los días de apertura</summary>
                        <div class="days-options">
                            @foreach($diasSemana as $numeroDia => $nombreDia)
                                <label class="day-option">
                                    <input
                                        type="checkbox"
                                        name="dias_apertura[]"
                                        id="edit_dia_{{ $numeroDia }}"
                                        value="{{ $numeroDia }}"
                                    >
                                    <span>{{ $nombreDia }}</span>
                                </label>
                            @endforeach
                        </div>
                    </details>
                </div>

                <div class="form-group">
                    <label>Máximo de citas simultáneas</label>
                    <input type="number" name="max_citas_simultaneas" id="edit_max_citas" min="1" max="50" required>
                </div>

                <div class="form-group">
                    <label>Categoría</label>
                    <select name="id_categoria" id="edit_categoria" required class="form-control">
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id_Categoria }}">{{ \Illuminate\Support\Str::title($categoria->nombre) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Fotos de la empresa (máximo 5)</label>
                    <input type="file" name="fotos_empresa[]" accept="image/*" multiple>
                </div>

                <div class="form-group">
                    <label>Fotos actuales</label>
                    <p class="hours-placeholder">Puedes eliminar imágenes concretas y se guardará al pulsar "Guardar cambios".</p>
                    <div id="editCurrentPhotos" class="edit-photos-grid"></div>
                    <div id="editDeletePhotosInputs"></div>
                </div>

                <button type="submit" class="btn-auth">Guardar cambios</button>
            </form>
        </div>
    </div>
</div>

<div id="vacationsBusinessModal" class="modal-overlay">
    <div class="modal-window modal-window-small">
        <div class="modal-header">
            <h2>Vacaciones del negocio</h2>
            <button type="button" class="close-btn" data-close-modal="vacationsBusinessModal">&times;</button>
        </div>
        <div class="modal-body">
            <form method="POST" action="" id="vacationsBusinessForm">
                @csrf
                @method('PATCH')

                <div class="appointment-summary appointment-summary-single">
                    <div class="summary-block">
                        <span class="summary-label">Negocio</span>
                        <strong id="vacationsBusinessName">Negocio</strong>
                    </div>
                </div>

                <div class="form-group">
                    <label>Desde</label>
                    <input type="date" name="vacaciones_desde" id="vacaciones_desde" required>
                </div>

                <div class="form-group">
                    <label>Hasta</label>
                    <input type="date" name="vacaciones_hasta" id="vacaciones_hasta" required>
                </div>

                <button type="submit" class="btn-auth">Guardar vacaciones</button>
            </form>
        </div>
    </div>
</div>

<div id="deleteBusinessModal" class="modal-overlay">
    <div class="modal-window modal-window-small">
        <div class="modal-header">
            <h2>Eliminar negocio</h2>
            <button type="button" class="close-btn" data-close-modal="deleteBusinessModal">&times;</button>
        </div>
        <div class="modal-body">
            <form method="POST" action="" id="deleteBusinessForm">
                @csrf
                @method('DELETE')

                <div class="appointment-summary appointment-summary-single">
                    <div class="summary-block">
                        <span class="summary-label">Doble verificación</span>
                        <strong id="deleteBusinessName">Negocio</strong>
                        <p class="hours-placeholder">Escribe <strong>ELIMINAR</strong> para confirmar.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label>Confirmación</label>
                    <input type="text" name="confirmacion_eliminar" placeholder="ELIMINAR" required>
                </div>

                <button type="submit" class="btn-auth btn-cancel-submit">Eliminar negocio</button>
            </form>
        </div>
    </div>
</div>

<script>
    function openModal() {
        const modal = document.getElementById('businessModal');
        modal.style.display = 'flex';
        modal.style.zIndex = '99999';
    }

    function closeModal() {
        document.getElementById('businessModal').style.display = 'none';
    }

    window.addEventListener('click', function(e) {
        const modal = document.getElementById('businessModal');
        if (e.target === modal) {
            closeModal();
        }
    });

    const optionButtons = document.querySelectorAll('.business-options-btn');
    const bubbleMenus = document.querySelectorAll('.bubble-menu');
    const modalOpeners = document.querySelectorAll('[data-open-modal]');
    const modalClosers = document.querySelectorAll('[data-close-modal]');
    const carousels = document.querySelectorAll('[data-carousel]');

    const createBusinessForm = document.getElementById('businessCreateForm');
    const editBusinessForm = document.getElementById('editBusinessForm');
    const vacationsBusinessForm = document.getElementById('vacationsBusinessForm');
    const deleteBusinessForm = document.getElementById('deleteBusinessForm');
    const editDayInputs = document.querySelectorAll('#editBusinessForm input[name="dias_apertura[]"]');
    const createSplitCheckbox = document.getElementById('create_jornada_partida');
    const createFullFields = document.getElementById('create_jornada_completa_fields');
    const createSplitFields = document.getElementById('create_jornada_partida_fields');
    const createHorarioHidden = document.getElementById('create_horario');
    const createHorarioError = document.getElementById('create_horario_error');
    const editSplitCheckbox = document.getElementById('edit_jornada_partida');
    const editFullFields = document.getElementById('edit_jornada_completa_fields');
    const editSplitFields = document.getElementById('edit_jornada_partida_fields');
    const editHorarioHidden = document.getElementById('edit_horario');
    const editHorarioError = document.getElementById('edit_horario_error');
    const editCurrentPhotos = document.getElementById('editCurrentPhotos');
    const editDeletePhotosInputs = document.getElementById('editDeletePhotosInputs');

    function horaATotalMinutos(hora) {
        const [horas, minutos] = (hora || '').split(':').map(Number);
        if (!Number.isInteger(horas) || !Number.isInteger(minutos)) {
            return NaN;
        }

        return (horas * 60) + minutos;
    }

    function mostrarErrorHorario(errorNode, mensaje) {
        if (!errorNode) {
            return;
        }

        errorNode.textContent = mensaje || '';
    }

    function actualizarVisibilidadHorario(splitCheckbox, fullFields, splitFields) {
        if (!splitCheckbox || !fullFields || !splitFields) {
            return;
        }

        const esJornadaPartida = splitCheckbox.checked;
        fullFields.style.display = esJornadaPartida ? 'none' : '';
        splitFields.style.display = esJornadaPartida ? '' : 'none';
    }

    function construirHorarioDesdeFormulario(config) {
        const esJornadaPartida = config.splitCheckbox.checked;

        if (!esJornadaPartida) {
            const inicio = document.getElementById(config.inicioCompletaId).value;
            const fin = document.getElementById(config.finCompletaId).value;

            if (horaATotalMinutos(fin) <= horaATotalMinutos(inicio)) {
                return { ok: false, mensaje: 'En jornada completa, la hora de fin debe ser posterior a la de inicio.' };
            }

            return { ok: true, horario: inicio + ' - ' + fin };
        }

        const inicio1 = document.getElementById(config.inicioPartida1Id).value;
        const fin1 = document.getElementById(config.finPartida1Id).value;
        const inicio2 = document.getElementById(config.inicioPartida2Id).value;
        const fin2 = document.getElementById(config.finPartida2Id).value;

        if (horaATotalMinutos(fin1) <= horaATotalMinutos(inicio1)) {
            return { ok: false, mensaje: 'En jornada partida, el fin del primer tramo debe ser posterior al inicio.' };
        }

        if (horaATotalMinutos(fin2) <= horaATotalMinutos(inicio2)) {
            return { ok: false, mensaje: 'En jornada partida, el fin del segundo tramo debe ser posterior al inicio.' };
        }

        if (horaATotalMinutos(inicio2) < horaATotalMinutos(fin1)) {
            return { ok: false, mensaje: 'El segundo tramo debe empezar después de terminar el primero.' };
        }

        return { ok: true, horario: inicio1 + ' - ' + fin1 + ' / ' + inicio2 + ' - ' + fin2 };
    }

    function parsearHorario(horario) {
        const patron = /^\s*(\d{2}:\d{2})\s*-\s*(\d{2}:\d{2})(?:\s*\/\s*(\d{2}:\d{2})\s*-\s*(\d{2}:\d{2}))?\s*$/;
        const coincidencias = (horario || '').match(patron);

        if (!coincidencias) {
            return null;
        }

        return {
            inicio1: coincidencias[1],
            fin1: coincidencias[2],
            inicio2: coincidencias[3] || null,
            fin2: coincidencias[4] || null
        };
    }

    function aplicarHorarioEnFormularioEdicion(horario) {
        const parseado = parsearHorario(horario);
        const editInicioCompleta = document.getElementById('edit_horario_inicio_1');
        const editFinCompleta = document.getElementById('edit_horario_fin_1');
        const editInicioPartida1 = document.getElementById('edit_horario_inicio_2a');
        const editFinPartida1 = document.getElementById('edit_horario_fin_2a');
        const editInicioPartida2 = document.getElementById('edit_horario_inicio_2b');
        const editFinPartida2 = document.getElementById('edit_horario_fin_2b');

        if (!parseado) {
            editSplitCheckbox.checked = false;
            editInicioCompleta.value = '09:00';
            editFinCompleta.value = '14:00';
            editInicioPartida1.value = '09:00';
            editFinPartida1.value = '14:00';
            editInicioPartida2.value = '16:00';
            editFinPartida2.value = '20:00';
            actualizarVisibilidadHorario(editSplitCheckbox, editFullFields, editSplitFields);
            return;
        }

        const esPartida = Boolean(parseado.inicio2 && parseado.fin2);
        editSplitCheckbox.checked = esPartida;
        editInicioCompleta.value = parseado.inicio1;
        editFinCompleta.value = parseado.fin1;
        editInicioPartida1.value = parseado.inicio1;
        editFinPartida1.value = parseado.fin1;
        editInicioPartida2.value = parseado.inicio2 || '16:00';
        editFinPartida2.value = parseado.fin2 || '20:00';
        actualizarVisibilidadHorario(editSplitCheckbox, editFullFields, editSplitFields);
    }

    function prepararHorarioYValidar(config) {
        const resultado = construirHorarioDesdeFormulario(config);
        if (!resultado.ok) {
            mostrarErrorHorario(config.errorNode, resultado.mensaje);
            return false;
        }

        config.hiddenNode.value = resultado.horario;
        mostrarErrorHorario(config.errorNode, '');
        return true;
    }

    function limpiarFotosMarcadasParaEliminar() {
        if (editDeletePhotosInputs) {
            editDeletePhotosInputs.innerHTML = '';
        }
    }

    function marcarFotoParaEliminar(nombreFoto, cardNode, buttonNode) {
        if (!editDeletePhotosInputs || !nombreFoto) {
            return;
        }

        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'fotos_eliminar[]';
        hidden.value = nombreFoto;
        editDeletePhotosInputs.appendChild(hidden);

        if (cardNode) {
            cardNode.classList.add('photo-marked-delete');
        }
        if (buttonNode) {
            buttonNode.disabled = true;
            buttonNode.textContent = 'Marcada para eliminar';
        }
    }

    function renderizarFotosEdicion(fotos) {
        if (!editCurrentPhotos) {
            return;
        }

        editCurrentPhotos.innerHTML = '';
        limpiarFotosMarcadasParaEliminar();

        if (!Array.isArray(fotos) || fotos.length === 0) {
            editCurrentPhotos.innerHTML = '<p class="hours-placeholder">Este negocio no tiene imágenes guardadas.</p>';
            return;
        }

        fotos.forEach((foto) => {
            if (typeof foto !== 'string' || !foto.trim()) {
                return;
            }

            const card = document.createElement('div');
            card.className = 'edit-photo-card';

            const image = document.createElement('img');
            image.src = '/img/empresas/' + foto;
            image.alt = 'Foto del negocio';
            image.className = 'edit-photo-thumb';

            const deleteButton = document.createElement('button');
            deleteButton.type = 'button';
            deleteButton.className = 'edit-photo-delete-btn';
            deleteButton.textContent = 'Eliminar';
            deleteButton.addEventListener('click', function () {
                marcarFotoParaEliminar(foto, card, deleteButton);
            });

            card.appendChild(image);
            card.appendChild(deleteButton);
            editCurrentPhotos.appendChild(card);
        });
    }

    optionButtons.forEach((button) => {
        button.addEventListener('click', function (event) {
            event.stopPropagation();
            const targetId = button.dataset.target;

            bubbleMenus.forEach((menu) => {
                if (menu.id !== targetId) {
                    menu.classList.remove('is-open');
                }
            });

            const menu = document.getElementById(targetId);
            if (menu) {
                menu.classList.toggle('is-open');
            }
        });
    });

    document.addEventListener('click', function () {
        bubbleMenus.forEach((menu) => menu.classList.remove('is-open'));
    });

    modalOpeners.forEach((button) => {
        button.addEventListener('click', function (event) {
            event.stopPropagation();
            const modalId = button.dataset.openModal;
            const modal = document.getElementById(modalId);

            if (modalId === 'editBusinessModal' && editBusinessForm) {
                editBusinessForm.action = '/empresa/' + button.dataset.id;
                document.getElementById('edit_nombre').value = button.dataset.nombre;
                document.getElementById('edit_cif').value = button.dataset.cif;
                document.getElementById('edit_ciudad').value = button.dataset.ciudad;
                document.getElementById('edit_direccion').value = button.dataset.direccion;
                aplicarHorarioEnFormularioEdicion(button.dataset.horario);
                document.getElementById('edit_categoria').value = button.dataset.categoria;
                document.getElementById('edit_max_citas').value = button.dataset.maxCitas || '1';
                let fotos = [];
                try {
                    fotos = JSON.parse(button.dataset.fotos || '[]');
                } catch (error) {
                    fotos = [];
                }
                renderizarFotosEdicion(fotos);

                const diasApertura = (button.dataset.diasApertura || '')
                    .split(',')
                    .map((value) => Number(value))
                    .filter((value) => Number.isInteger(value));

                editDayInputs.forEach((input) => {
                    input.checked = diasApertura.includes(Number(input.value));
                });
            }

            if (modalId === 'vacationsBusinessModal' && vacationsBusinessForm) {
                vacationsBusinessForm.action = '/empresa/' + button.dataset.id + '/vacaciones';
                document.getElementById('vacationsBusinessName').textContent = button.dataset.nombre;
                document.getElementById('vacaciones_desde').value = button.dataset.vacacionesDesde || '';
                document.getElementById('vacaciones_hasta').value = button.dataset.vacacionesHasta || '';
            }

            if (modalId === 'deleteBusinessModal' && deleteBusinessForm) {
                deleteBusinessForm.action = '/empresa/' + button.dataset.id;
                document.getElementById('deleteBusinessName').textContent = button.dataset.nombre;
            }

            if (modal) {
                bubbleMenus.forEach((menu) => menu.classList.remove('is-open'));
                modal.style.display = 'flex';
            }
        });
    });

    if (createSplitCheckbox) {
        createSplitCheckbox.addEventListener('change', function () {
            actualizarVisibilidadHorario(createSplitCheckbox, createFullFields, createSplitFields);
        });
        actualizarVisibilidadHorario(createSplitCheckbox, createFullFields, createSplitFields);
    }

    if (editSplitCheckbox) {
        editSplitCheckbox.addEventListener('change', function () {
            actualizarVisibilidadHorario(editSplitCheckbox, editFullFields, editSplitFields);
        });
        actualizarVisibilidadHorario(editSplitCheckbox, editFullFields, editSplitFields);
    }

    if (createBusinessForm && createHorarioHidden) {
        createBusinessForm.addEventListener('submit', function (event) {
            const esValido = prepararHorarioYValidar({
                splitCheckbox: createSplitCheckbox,
                inicioCompletaId: 'create_horario_inicio_1',
                finCompletaId: 'create_horario_fin_1',
                inicioPartida1Id: 'create_horario_inicio_2a',
                finPartida1Id: 'create_horario_fin_2a',
                inicioPartida2Id: 'create_horario_inicio_2b',
                finPartida2Id: 'create_horario_fin_2b',
                hiddenNode: createHorarioHidden,
                errorNode: createHorarioError
            });

            if (!esValido) {
                event.preventDefault();
            }
        });
    }

    if (editBusinessForm && editHorarioHidden) {
        editBusinessForm.addEventListener('submit', function (event) {
            const esValido = prepararHorarioYValidar({
                splitCheckbox: editSplitCheckbox,
                inicioCompletaId: 'edit_horario_inicio_1',
                finCompletaId: 'edit_horario_fin_1',
                inicioPartida1Id: 'edit_horario_inicio_2a',
                finPartida1Id: 'edit_horario_fin_2a',
                inicioPartida2Id: 'edit_horario_inicio_2b',
                finPartida2Id: 'edit_horario_fin_2b',
                hiddenNode: editHorarioHidden,
                errorNode: editHorarioError
            });

            if (!esValido) {
                event.preventDefault();
            }
        });
    }

    modalClosers.forEach((button) => {
        button.addEventListener('click', function () {
            const modal = document.getElementById(button.dataset.closeModal);
            if (modal) {
                modal.style.display = 'none';
            }
        });
    });

    window.addEventListener('click', function(event) {
        ['editBusinessModal', 'vacationsBusinessModal', 'deleteBusinessModal'].forEach((modalId) => {
            const modal = document.getElementById(modalId);
            if (modal && event.target === modal) {
                modal.style.display = 'none';
            }
        });
    });

    function initBusinessCarousels() {
        carousels.forEach((carousel) => {
            const track = carousel.querySelector('.business-carousel-track');
            const slides = carousel.querySelectorAll('.business-carousel-image');
            const prev = carousel.querySelector('[data-carousel-prev]');
            const next = carousel.querySelector('[data-carousel-next]');
            let index = 0;
            let touchStartX = 0;
            let touchEndX = 0;

            if (!track || slides.length <= 1) {
                return;
            }

            function moveTo(newIndex) {
                index = (newIndex + slides.length) % slides.length;
                track.style.transform = 'translateX(-' + (index * 100) + '%)';
            }

            if (prev) {
                prev.addEventListener('click', function () {
                    moveTo(index - 1);
                });
            }

            if (next) {
                next.addEventListener('click', function () {
                    moveTo(index + 1);
                });
            }

            carousel.addEventListener('touchstart', function (event) {
                touchStartX = event.changedTouches[0].clientX;
            }, { passive: true });

            carousel.addEventListener('touchend', function (event) {
                touchEndX = event.changedTouches[0].clientX;
                const delta = touchEndX - touchStartX;

                if (Math.abs(delta) < 40) {
                    return;
                }

                if (delta < 0) {
                    moveTo(index + 1);
                } else {
                    moveTo(index - 1);
                }
            }, { passive: true });
        });
    }

    initBusinessCarousels();
</script>
@endsection
