@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/menuPrincipal.css') }}">

@php
    $usuarioAutenticado = auth()->check();
    $enlaceMisCitas = $usuarioAutenticado ? route('mis-citas') : route('login');
    $enlaceFavoritos = $usuarioAutenticado ? route('favoritos.index') : route('login');
    $hayCategoria = !is_null($categoriaSeleccionada);
    $diasSemana = [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        7 => 'Domingo',
    ];
    $imagenesCategorias = [
        'inicio' => asset('categorias/inicio.png'),
        'salud' => asset('categorias/salud.png'),
        'restaurantes' => asset('categorias/restaurantes.png'),
        'peluquerías' => asset('categorias/peluquerias.png'),
        'peluquerias' => asset('categorias/peluquerias.png'),
        'extraescolares' => asset('categorias/extraescolares.png'),
        'talleres' => asset('categorias/talleres.png'),
        'comercio local' => asset('categorias/comerciolocal.png'),
        'otros' => asset('categorias/otros.png'),
    ];
@endphp

<div class="dashboard-wrapper">
    <header class="main-header">
        <div class="header-left">
            <button
                type="button"
                class="menu-toggle"
                aria-label="Mostrar categorías"
                aria-controls="categoriesSidebar"
                aria-expanded="false"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>

            <a href="{{ route('home') }}" class="brand-link">
                <img src="{{ asset('emoticonos/Logo DailyDates.png') }}" alt="Logo de DailyDates" class="brand-logo">
            </a>
        </div>

        <nav class="nav-tabs">
            <a href="{{ route('home') }}" class="tab-item {{ !$hayCategoria ? 'active' : '' }}">Inicio</a>
            <a href="{{ $enlaceMisCitas }}" class="tab-item">Mis citas</a>
            <a href="{{ $enlaceFavoritos }}" class="tab-item">Favoritos</a>
            <a href="{{ route('home') }}#contacto" class="tab-item">Contáctanos</a>
        </nav>

        <div class="header-actions">
            @if($usuarioAutenticado)
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="session-btn session-btn-logout">Cerrar sesión</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="session-btn session-btn-login">Login</a>
            @endif
        </div>
    </header>

    <div class="toast-stack" id="toastStack"></div>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="page-layout page-layout-single">
        <aside class="sidebar" id="categoriesSidebar">
            <nav class="category-nav">
                <a href="{{ route('home') }}" class="category-link {{ !$hayCategoria ? 'active' : '' }}">
                    <span class="category-icon category-icon-image">
                        <img src="{{ $imagenesCategorias['inicio'] }}" alt="Inicio">
                    </span>
                    <span>
                        <strong>Inicio</strong>
                    </span>
                </a>

                @foreach($categorias as $categoria)
                    <a
                        href="{{ route('home', ['categoria' => $categoria->id_Categoria]) }}"
                        class="category-link {{ $hayCategoria && $categoriaSeleccionada->id_Categoria === $categoria->id_Categoria ? 'active' : '' }}"
                    >
                        <span class="category-icon category-icon-image">
                            <img
                                src="{{ $imagenesCategorias[\Illuminate\Support\Str::lower($categoria->nombre)] ?? $imagenesCategorias['otros'] }}"
                                alt="{{ \Illuminate\Support\Str::title($categoria->nombre) }}"
                            >
                        </span>
                        <span>
                            <strong>{{ \Illuminate\Support\Str::title($categoria->nombre) }}</strong>
                        </span>
                    </a>
                @endforeach
            </nav>
        </aside>

        <main class="content-shell">
            <section class="main-panel">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            @if(!$hayCategoria)
                <section class="single-section single-section-intro">
                    <div class="hero-copy">
                        <span class="section-pill">Inicio</span>
                        <h1 class="hero-title">Encuentra servicios y negocios por categoría desde un mismo lugar.</h1>
                        <p class="hero-text">
                            Busca servicios cerca de ti y gestiona tus citas en segundos.
                        </p>

                        <div class="hero-actions">
                            <a href="#ayuda" class="primary-link">Ver ayuda</a>
                            <a href="#contacto" class="secondary-link">Ir a contacto</a>
                        </div>
                    </div>
                </section>

                <div class="section-divider"></div>

                <section class="single-section" id="sobre-app">
                    <article>
                        <span class="section-pill">Sobre la app</span>
                        <h2>Reservas sencillas en un clic</h2>
                        <p>
                            DailyDates centraliza la oferta de servicios de tu comunidad en un único lugar.
                            Una solucion agil e intuitiva para optimizar tu dia a dia.
                        </p>

                        <div class="benefits-grid">
                            <article class="benefit-card">
                                <span class="benefit-icon">
                                    <img src="{{ asset('emoticonos/ahorro de tiempo.png') }}" alt="Ahorro de tiempo">
                                </span>
                                <h3>Ahorro de tiempo</h3>
                                <p>Olvidate de llamar por telefono. Reserva en menos de un minuto.</p>
                            </article>
                            <article class="benefit-card">
                                <span class="benefit-icon">
                                    <img src="{{ asset('emoticonos/recordatorios.png') }}" alt="Recordatorios">
                                </span>
                                <h3>Recordatorios</h3>
                                <p>Recibe avisos para que nunca olvides una cita pendiente.</p>
                            </article>
                            <article class="benefit-card">
                                <span class="benefit-icon">
                                    <img src="{{ asset('emoticonos/negocios locales.png') }}" alt="Negocios locales">
                                </span>
                                <h3>Negocios locales</h3>
                                <p>Apoya al comercio de tu barrio descubriendo nuevos lugares.</p>
                            </article>
                        </div>
                    </article>
                </section>

                <div class="section-divider"></div>

                <section class="single-section" id="ayuda">
                    <article>
                        <span class="section-pill">Ayuda</span>
                        <h2>Preguntas frecuentes</h2>
                        <div class="faq-accordion">
                            <details class="faq-item">
                                <summary>¿Puedo cancelar una cita si me surge algo?</summary>
                                <p>Si, desde tu panel de usuario hasta 24 horas antes.</p>
                            </details>
                            <details class="faq-item">
                                <summary>¿Tiene algun coste usar la plataforma?</summary>
                                <p>No, para clientes es 100% gratuita.</p>
                            </details>
                            <details class="faq-item">
                                <summary>¿Como reservo una cita?</summary>
                                <p>Elige categoria, selecciona negocio y escoge una franja disponible.</p>
                            </details>
                            <details class="faq-item">
                                <summary>¿Que hago si detecto un error?</summary>
                                <p>En Contáctanos puedes enviarnos incidencia y te ayudamos rapido.</p>
                            </details>
                        </div>
                    </article>
                </section>
            @else
                <section class="single-section">
                    <span class="section-pill">Categoría seleccionada</span>
                    <h1 class="hero-title">{{ \Illuminate\Support\Str::title($categoriaSeleccionada->nombre) }}</h1>
                    <p class="hero-text">{{ $categoriaSeleccionada->descripcion }}</p>
                </section>

                <div class="section-divider"></div>

                <section class="single-section businesses-section">
                    <div class="section-heading">
                        <div>
                            <span class="section-pill">Negocios</span>
                            <h2>Disponibles en esta categoría</h2>
                        </div>
                        <p>{{ $empresas->count() }} resultado{{ $empresas->count() === 1 ? '' : 's' }}</p>
                    </div>

                    <div class="empresas-grid">
                        @forelse($empresas as $empresa)
                            @php
                                $esFavorita = in_array($empresa->id_Empresa, $favoritasIds ?? [], true);
                                $fotosEmpresa = $empresa->galeria_fotos;
                                $resumenValoraciones = $valoracionesPorEmpresa[$empresa->id_Empresa] ?? null;
                                $mediaValoracion = $resumenValoraciones['media'] ?? null;
                                $totalValoraciones = $resumenValoraciones['total'] ?? 0;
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

                                    @if($usuarioAutenticado)
                                        <form method="POST" action="{{ route('favoritos.toggle') }}" class="favorite-form">
                                            @csrf
                                            <input type="hidden" name="id_empresa" value="{{ $empresa->id_Empresa }}">
                                            <button type="submit" class="favorite-btn" aria-label="{{ $esFavorita ? 'Quitar de favoritos' : 'Añadir a favoritos' }}">
                                                <img
                                                    src="{{ asset($esFavorita ? 'emoticonos/corazonrojo.png' : 'emoticonos/corazonvacio.png') }}"
                                                    alt="{{ $esFavorita ? 'Favorito activo' : 'Favorito inactivo' }}"
                                                    data-active-src="{{ asset('emoticonos/corazonrojo.png') }}"
                                                    data-inactive-src="{{ asset('emoticonos/corazonvacio.png') }}"
                                                >
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                <div class="business-info">
                                    <span class="badge">{{ \Illuminate\Support\Str::title($categoriaSeleccionada->nombre) }}</span>
                                    <h3>{{ $empresa->nombre }}</h3>
                                    <p><i class="fas fa-map-marker-alt"></i> {{ $empresa->ciudad }}, {{ $empresa->direccion }}</p>
                                    <p><i class="fas fa-clock"></i> {{ $empresa->Horario }}</p>
                                    <p><i class="fas fa-calendar-week"></i> Días: {{ $diasAperturaTexto }}</p>
                                    <p><i class="fas fa-users"></i> Máx. citas por hora: {{ max(1, (int) ($empresa->max_citas_simultaneas ?? 1)) }}</p>
                                    <p class="rating-row">
                                        <i class="fas fa-star"></i>
                                        @if(is_null($mediaValoracion))
                                            Sin valoraciones todavía
                                        @else
                                            <span class="stars-inline">
                                                @for($estrella = 1; $estrella <= 5; $estrella++)
                                                    <img
                                                        src="{{ asset('emoticonos/estrella.png') }}"
                                                        alt="Estrella {{ $estrella }}"
                                                        class="rating-star-image {{ $mediaValoracion >= $estrella ? 'active' : 'inactive' }}"
                                                    >
                                                @endfor
                                            </span>
                                            {{ number_format($mediaValoracion, 1) }}/5 ({{ $totalValoraciones }})
                                        @endif
                                    </p>
                                    @if($usuarioAutenticado)
                                        <button
                                            type="button"
                                            class="btn-add-cita"
                                            data-empresa-id="{{ $empresa->id_Empresa }}"
                                            data-empresa-nombre="{{ $empresa->nombre }}"
                                            data-categoria-nombre="{{ \Illuminate\Support\Str::title($categoriaSeleccionada->nombre) }}"
                                            data-horas-url="{{ route('citas.horas', ['empresa' => $empresa->id_Empresa]) }}"
                                        >
                                            Añadir cita
                                        </button>
                                    @else
                                        <a href="{{ route('login') }}" class="btn-add-cita btn-add-cita-link">Inicia sesión para reservar</a>
                                    @endif
                                </div>
                            </article>
                        @empty
                            <div class="empty-state">
                                <h3>No hay negocios disponibles en esta categoría</h3>
                                <p>Cuando se registren nuevos establecimientos aparecerán aquí automáticamente.</p>
                                <a href="{{ route('home') }}" class="primary-link">Volver al inicio</a>
                            </div>
                        @endforelse
                    </div>
                </section>
            @endif

            <div class="section-divider"></div>

            <section class="single-section contact-panel" id="contacto">
                @php
                    $esClienteAutenticado = $usuarioAutenticado && auth()->user()->role === 'cliente';
                    $mostrarFormularioCliente = $esClienteAutenticado || old('tipo_contacto') === 'cliente';
                @endphp
                <span class="section-pill">Contáctanos</span>
                <h2>Escríbenos según tu perfil</h2>
                <p>
                    {{ $mostrarFormularioCliente
                        ? 'Atendemos incidencias, dudas, ayuda y asistencia para clientes.'
                        : 'Si tienes un negocio, te ayudamos a entrar en DailyDates.' }}
                </p>

                <div class="contact-forms-grid contact-forms-grid-single">
                    @if(!$mostrarFormularioCliente)
                        <article class="contact-card contact-card-compact">
                        <h3>Empresarios</h3>
                        <p>Cuéntanos tu negocio y te contactamos para darte de alta en DailyDates.</p>
                        <form method="POST" action="{{ route('contacto.store', request()->query()) }}" class="contact-mini-form">
                            @csrf
                            <input type="hidden" name="tipo_contacto" value="empresario">

                            <div class="form-group">
                                <label for="contacto_emp_nombre">Nombre</label>
                                <input type="text" id="contacto_emp_nombre" name="nombre" value="{{ old('tipo_contacto') === 'empresario' ? old('nombre') : '' }}" required>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="contacto_emp_email">Email</label>
                                    <input type="email" id="contacto_emp_email" name="email" value="{{ old('tipo_contacto') === 'empresario' ? old('email') : '' }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="contacto_emp_telefono">Teléfono</label>
                                    <input type="text" id="contacto_emp_telefono" name="telefono" value="{{ old('tipo_contacto') === 'empresario' ? old('telefono') : '' }}">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="contacto_emp_negocio">Nombre del negocio</label>
                                    <input type="text" id="contacto_emp_negocio" name="nombre_negocio" value="{{ old('tipo_contacto') === 'empresario' ? old('nombre_negocio') : '' }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="contacto_emp_ciudad">Ciudad</label>
                                    <input type="text" id="contacto_emp_ciudad" name="ciudad" value="{{ old('tipo_contacto') === 'empresario' ? old('ciudad') : '' }}">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="contacto_emp_mensaje">Mensaje</label>
                                <textarea id="contacto_emp_mensaje" name="mensaje" rows="3" required>{{ old('tipo_contacto') === 'empresario' ? old('mensaje') : '' }}</textarea>
                            </div>

                            <button type="submit" class="btn-auth">Enviar solicitud</button>
                        </form>
                        </article>
                    @else
                        <article class="contact-card contact-card-compact">
                        <h3>Clientes</h3>
                        <p>Usa este formulario para errores, ayuda, asistencia o cualquier consulta.</p>
                        <form method="POST" action="{{ route('contacto.store', request()->query()) }}" class="contact-mini-form">
                            @csrf
                            <input type="hidden" name="tipo_contacto" value="cliente">

                            <div class="form-group">
                                <label for="contacto_cli_nombre">Nombre</label>
                                <input type="text" id="contacto_cli_nombre" name="nombre" value="{{ old('tipo_contacto') === 'cliente' ? old('nombre') : '' }}" required>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="contacto_cli_email">Email</label>
                                    <input type="email" id="contacto_cli_email" name="email" value="{{ old('tipo_contacto') === 'cliente' ? old('email') : '' }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="contacto_cli_motivo">Motivo</label>
                                    <select id="contacto_cli_motivo" name="motivo" required>
                                        <option value="">Selecciona</option>
                                        <option value="error" {{ old('tipo_contacto') === 'cliente' && old('motivo') === 'error' ? 'selected' : '' }}>Error en la app</option>
                                        <option value="ayuda" {{ old('tipo_contacto') === 'cliente' && old('motivo') === 'ayuda' ? 'selected' : '' }}>Pedir ayuda</option>
                                        <option value="asistencia" {{ old('tipo_contacto') === 'cliente' && old('motivo') === 'asistencia' ? 'selected' : '' }}>Asistencia</option>
                                        <option value="otro" {{ old('tipo_contacto') === 'cliente' && old('motivo') === 'otro' ? 'selected' : '' }}>Otro</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="contacto_cli_mensaje">Mensaje</label>
                                <textarea id="contacto_cli_mensaje" name="mensaje" rows="4" required>{{ old('tipo_contacto') === 'cliente' ? old('mensaje') : '' }}</textarea>
                            </div>

                            <button type="submit" class="btn-auth">Enviar consulta</button>
                        </form>
                        </article>
                    @endif
                </div>
            </section>
            </section>

        </main>
    </div>
</div>

@if($usuarioAutenticado)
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
@endif

<script>
    const toggleButton = document.querySelector('.menu-toggle');
    const sidebar = document.getElementById('categoriesSidebar');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');
    const categoryLinks = document.querySelectorAll('.category-link');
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

    function closeSidebar() {
        if (!sidebar || !toggleButton || !sidebarBackdrop) {
            return;
        }

        sidebar.classList.remove('is-open');
        sidebarBackdrop.classList.remove('is-open');
        toggleButton.setAttribute('aria-expanded', 'false');
    }

    if (toggleButton && sidebar && sidebarBackdrop) {
        toggleButton.addEventListener('click', function () {
            const isOpen = sidebar.classList.toggle('is-open');
            sidebarBackdrop.classList.toggle('is-open', isOpen);
            toggleButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        sidebarBackdrop.addEventListener('click', closeSidebar);
        categoryLinks.forEach((link) => link.addEventListener('click', closeSidebar));
    }

    function resetHoursPanel(message) {
        if (!hoursPanel || !appointmentHoraInput || !appointmentSubmit) {
            return;
        }

        hoursPanel.innerHTML = '<p class="hours-placeholder">' + message + '</p>';
        appointmentHoraInput.value = '';
        appointmentSubmit.disabled = true;
    }

    function openAppointmentModal(button) {
        if (!appointmentModal) {
            return;
        }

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

    if (appointmentButtons.length > 0 && appointmentModal) {
        appointmentButtons.forEach((button) => {
            button.addEventListener('click', function () {
                openAppointmentModal(button);
            });
        });
    }

    if (closeAppointmentModal && appointmentModal) {
        closeAppointmentModal.addEventListener('click', function () {
            appointmentModal.style.display = 'none';
        });

        appointmentModal.addEventListener('click', function (event) {
            if (event.target === appointmentModal) {
                appointmentModal.style.display = 'none';
            }
        });
    }

    if (appointmentFecha) {
        appointmentFecha.addEventListener('change', loadAvailableHours);
    }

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
