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
            <a href="{{ route('mis-citas') }}" class="tab-item">Mis citas</a>
            <a href="{{ route('favoritos.index') }}" class="tab-item active">Favoritos</a>
            <a href="{{ route('home') }}#contacto" class="tab-item">Contáctanos</a>
        </nav>

        <div class="header-actions">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="session-btn session-btn-logout">Cerrar sesión</button>
            </form>
        </div>
    </header>

    <div class="toast-stack" id="toastStack"></div>

    <main class="content-shell simple-page-shell">
        <section class="panel panel-wide">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            <span class="section-pill">Favoritos</span>
            <h1 class="hero-title">Tus negocios guardados</h1>
            <p class="hero-text">
                Aquí aparecen los negocios que has marcado con el corazón. Puedes quitar cualquier favorito cuando quieras.
            </p>
        </section>

        <section class="panel" id="favoritesPanel">
            @if($favoritos->isEmpty())
                <div class="empty-state">
                    <h3>Aún no tienes negocios favoritos</h3>
                    <p>Ve a una categoría, pulsa el corazón y aparecerán aquí automáticamente.</p>
                    <a href="{{ route('home') }}" class="primary-link">Explorar categorías</a>
                </div>
            @else
                <div class="empresas-grid" id="favoritesGrid">
                    @foreach($favoritos as $empresa)
                        @php
                            $fotosEmpresa = $empresa->galeria_fotos;
                            $diasApertura = collect($empresa->dias_apertura ?? [1, 2, 3, 4, 5, 6, 7])
                                ->map(fn ($dia) => (int) $dia)
                                ->filter(fn ($dia) => isset($diasSemana[$dia]))
                                ->unique()
                                ->sort()
                                ->values();
                            $diasAperturaTexto = $diasApertura->map(fn ($dia) => $diasSemana[$dia])->implode(', ');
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

                                <form method="POST" action="{{ route('favoritos.toggle') }}" class="favorite-form" data-remove-card-on-unfavorite="true">
                                    @csrf
                                    <input type="hidden" name="id_empresa" value="{{ $empresa->id_Empresa }}">
                                    <button type="submit" class="favorite-btn" aria-label="Quitar de favoritos">
                                        <img
                                            src="{{ asset('emoticonos/corazonrojo.png') }}"
                                            alt="Favorito activo"
                                            data-active-src="{{ asset('emoticonos/corazonrojo.png') }}"
                                            data-inactive-src="{{ asset('emoticonos/corazonvacio.png') }}"
                                        >
                                    </button>
                                </form>
                            </div>

                            <div class="business-info">
                                <span class="badge">{{ \Illuminate\Support\Str::title($empresa->categoria->nombre ?? 'General') }}</span>
                                <h3>{{ $empresa->nombre }}</h3>
                                <p><i class="fas fa-map-marker-alt"></i> {{ $empresa->ciudad }}, {{ $empresa->direccion }}</p>
                                <p><i class="fas fa-clock"></i> {{ $empresa->Horario }}</p>
                                <p><i class="fas fa-calendar-week"></i> Días: {{ $diasAperturaTexto }}</p>
                                <p><i class="fas fa-users"></i> Máx. citas por hora: {{ max(1, (int) ($empresa->max_citas_simultaneas ?? 1)) }}</p>
                                <button
                                    type="button"
                                    class="btn-add-cita"
                                    data-empresa-id="{{ $empresa->id_Empresa }}"
                                    data-empresa-nombre="{{ $empresa->nombre }}"
                                    data-categoria-nombre="{{ \Illuminate\Support\Str::title($empresa->categoria->nombre ?? 'General') }}"
                                    data-horas-url="{{ route('citas.horas', ['empresa' => $empresa->id_Empresa]) }}"
                                >
                                    Añadir cita
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>
</div>

<template id="favoritesEmptyStateTemplate">
    <div class="empty-state">
        <h3>Aún no tienes negocios favoritos</h3>
        <p>Ve a una categoría, pulsa el corazón y aparecerán aquí automáticamente.</p>
        <a href="{{ route('home') }}" class="primary-link">Explorar categorías</a>
    </div>
</template>

<div id="appointmentModal" class="modal-overlay">
    <div class="modal-window modal-window-appointment">
        <div class="modal-header">
            <h2>Reservar cita</h2>
            <button type="button" class="close-btn" id="closeAppointmentModal">&times;</button>
        </div>

        <div class="modal-body">
            <form method="POST" action="{{ route('citas.store') }}" id="appointmentForm">
                @csrf
                <input type="hidden" name="id_empresa" id="appointmentEmpresaId">
                <input type="hidden" name="hora" id="appointmentHoraInput">

                <div class="appointment-summary">
                    <div class="summary-block">
                        <span class="summary-label">Servicio</span>
                        <strong id="appointmentCategoria">Selecciona una categoría</strong>
                    </div>
                    <div class="summary-block">
                        <span class="summary-label">Negocio</span>
                        <strong id="appointmentEmpresa">Selecciona un negocio</strong>
                    </div>
                </div>

                <div class="form-group">
                    <label for="appointmentFecha">Día</label>
                    <input
                        type="date"
                        name="fecha"
                        id="appointmentFecha"
                        min="{{ now()->toDateString() }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Hora</label>
                    <div class="hours-panel" id="hoursPanel">
                        <p class="hours-placeholder">Selecciona un día para ver las horas disponibles.</p>
                    </div>
                </div>

                <button type="submit" class="btn-auth" id="appointmentSubmit" disabled>Confirmar cita</button>
            </form>
        </div>
    </div>
</div>

<script>
    const appointmentButtons = document.querySelectorAll('.btn-add-cita[data-empresa-id]');
    const appointmentModal = document.getElementById('appointmentModal');
    const closeAppointmentModal = document.getElementById('closeAppointmentModal');
    const appointmentEmpresaId = document.getElementById('appointmentEmpresaId');
    const appointmentCategoria = document.getElementById('appointmentCategoria');
    const appointmentEmpresa = document.getElementById('appointmentEmpresa');
    const appointmentFecha = document.getElementById('appointmentFecha');
    const appointmentHoraInput = document.getElementById('appointmentHoraInput');
    const appointmentSubmit = document.getElementById('appointmentSubmit');
    const hoursPanel = document.getElementById('hoursPanel');
    const toastStack = document.getElementById('toastStack');
    const favoriteForms = document.querySelectorAll('.favorite-form');
    const favoritesPanel = document.getElementById('favoritesPanel');
    const favoritesGrid = document.getElementById('favoritesGrid');
    const favoritesEmptyStateTemplate = document.getElementById('favoritesEmptyStateTemplate');
    const carousels = document.querySelectorAll('[data-carousel]');
    let selectedHoursUrl = null;

    function showToast(title, message, type) {
        if (!toastStack) {
            return;
        }

        const toast = document.createElement('div');
        toast.className = 'toast-notification ' + (type === 'success' ? 'toast-success' : 'toast-error');
        toast.innerHTML = '<strong>' + title + '</strong><p>' + message + '</p>';
        toastStack.appendChild(toast);

        window.setTimeout(() => {
            toast.classList.add('toast-visible');
        }, 60);

        window.setTimeout(() => {
            toast.classList.remove('toast-visible');
            window.setTimeout(() => toast.remove(), 250);
        }, 3800);
    }

    function resetHoursPanel(message) {
        hoursPanel.innerHTML = '<p class="hours-placeholder">' + message + '</p>';
        appointmentHoraInput.value = '';
        appointmentSubmit.disabled = true;
    }

    function openAppointmentModal(button) {
        appointmentEmpresaId.value = button.dataset.empresaId;
        appointmentCategoria.textContent = button.dataset.categoriaNombre;
        appointmentEmpresa.textContent = button.dataset.empresaNombre;
        appointmentFecha.value = '';
        selectedHoursUrl = button.dataset.horasUrl;
        resetHoursPanel('Selecciona un día para ver las horas disponibles.');
        appointmentModal.style.display = 'flex';
    }

    async function loadAvailableHours() {
        if (!selectedHoursUrl || !appointmentFecha.value) {
            resetHoursPanel('Selecciona un día para ver las horas disponibles.');
            return;
        }

        resetHoursPanel('Cargando horas disponibles...');

        try {
            const response = await fetch(selectedHoursUrl + '?fecha=' + appointmentFecha.value, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (!response.ok || !Array.isArray(data.horas) || data.horas.length === 0) {
                const mensaje = data.mensaje || 'No hay horas disponibles para este día.';
                resetHoursPanel(mensaje);
                showToast('No disponible', mensaje, 'error');
                return;
            }

            hoursPanel.innerHTML = '';

            data.horas.forEach((hora) => {
                const hourButton = document.createElement('button');
                hourButton.type = 'button';
                hourButton.className = 'hour-option';
                hourButton.textContent = hora;

                hourButton.addEventListener('click', function () {
                    document.querySelectorAll('.hour-option').forEach((item) => item.classList.remove('active'));
                    hourButton.classList.add('active');
                    appointmentHoraInput.value = hora;
                    appointmentSubmit.disabled = false;
                });

                hoursPanel.appendChild(hourButton);
            });
        } catch (error) {
            resetHoursPanel('No se pudieron cargar las horas disponibles.');
            showToast('Error', 'No se pudieron cargar las horas disponibles.', 'error');
        }
    }

    if (appointmentButtons.length > 0) {
        appointmentButtons.forEach((button) => {
            button.addEventListener('click', function () {
                openAppointmentModal(button);
            });
        });
    }

    closeAppointmentModal.addEventListener('click', function () {
        appointmentModal.style.display = 'none';
    });

    appointmentModal.addEventListener('click', function (event) {
        if (event.target === appointmentModal) {
            appointmentModal.style.display = 'none';
        }
    });

    appointmentFecha.addEventListener('change', loadAvailableHours);

    async function handleFavoriteToggle(form) {
        const button = form.querySelector('.favorite-btn');
        const image = form.querySelector('img');

        if (!button || !image) {
            return;
        }

        button.disabled = true;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: new FormData(form)
            });

            const data = await response.json();

            if (!response.ok || typeof data.favorita !== 'boolean') {
                throw new Error('Respuesta inválida');
            }

            image.src = data.favorita ? image.dataset.activeSrc : image.dataset.inactiveSrc;
            image.alt = data.favorita ? 'Favorito activo' : 'Favorito inactivo';
            button.setAttribute('aria-label', data.favorita ? 'Quitar de favoritos' : 'Añadir a favoritos');
            showToast('Favoritos', data.mensaje || 'Favorito actualizado.', 'success');

            if (!data.favorita && form.dataset.removeCardOnUnfavorite === 'true') {
                const card = form.closest('.business-card');
                if (card) {
                    card.remove();
                }

                if (favoritesGrid && favoritesGrid.children.length === 0 && favoritesPanel && favoritesEmptyStateTemplate) {
                    favoritesGrid.remove();
                    favoritesPanel.appendChild(favoritesEmptyStateTemplate.content.cloneNode(true));
                }
            }
        } catch (error) {
            showToast('Error', 'No se pudo actualizar el favorito. Inténtalo de nuevo.', 'error');
        } finally {
            button.disabled = false;
        }
    }

    favoriteForms.forEach((form) => {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            handleFavoriteToggle(form);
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
