<?php

use App\Http\Controllers\CitaController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\FavoritoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UsuariosController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contacto', [HomeController::class, 'contacto'])->name('contacto.store');

// 2. RUTAS PARA INVITADOS
// accesibles si no se ha iniciado sesión.
Route::middleware('guest')->group(function () {
    // Pantalla y lógica de inicio de sesión
    Route::get('/login', [UsuariosController::class, 'mostrarLogin'])->name('login');
    Route::post('/login', [UsuariosController::class, 'login']);

    // Flujo de Registro (Selector de rol -> Formulario -> Guardar)
    Route::get('/register', [UsuariosController::class, 'seleccionarTipo'])->name('register');
    Route::get('/finalizar-registro', [UsuariosController::class, 'mostrarRegistro'])->name('registro.comun');
    Route::post('/finalizar-registro', [UsuariosController::class, 'store'])->name('registro.store');
});

// 3. RUTAS PROTEGIDAS (AUTH)
// solo accesibles para usuarios autenticados.
Route::middleware('auth')->group(function () {
    
    /**
     * DASHBOARD PRINCIPAL
     * Centraliza la vista según el rol del usuario (Cliente o Empresario).
     */
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    Route::get('/empresario/calendario', [CitaController::class, 'empresarioCalendario'])->name('empresario.calendario');
    Route::get('/mis-citas', [CitaController::class, 'index'])->name('mis-citas');
    Route::get('/citas/horas-disponibles/{empresa}', [CitaController::class, 'horasDisponibles'])->name('citas.horas');
    Route::post('/citas', [CitaController::class, 'store'])->name('citas.store');
    Route::post('/citas/cancelar', [CitaController::class, 'cancelarPorEmpresario'])->name('citas.cancelar');
    Route::post('/citas/descartar', [CitaController::class, 'descartarCanceladaPorCliente'])->name('citas.descartar');
    Route::post('/citas/valorar', [CitaController::class, 'valorarCitaPasada'])->name('citas.valorar');
    Route::get('/favoritos', [FavoritoController::class, 'index'])->name('favoritos.index');
    Route::post('/favoritos/toggle', [FavoritoController::class, 'toggle'])->name('favoritos.toggle');

    /**
     * GESTIÓN DE EMPRESAS
     * Ruta para procesar el formulario de creación de nuevos establecimientos.
     */
    Route::post('/empresa/guardar', [UsuariosController::class, 'guardarEmpresa'])->name('empresa.store');
    Route::put('/empresa/{empresa}', [EmpresaController::class, 'update'])->name('empresa.update');
    Route::delete('/empresa/{empresa}', [EmpresaController::class, 'destroy'])->name('empresa.destroy');
    Route::patch('/empresa/{empresa}/vacaciones', [EmpresaController::class, 'vacaciones'])->name('empresa.vacaciones');
    Route::patch('/empresa/{empresa}/toggle-desactivacion', [EmpresaController::class, 'toggleDesactivacion'])->name('empresa.toggle-desactivacion');

    /**
     * CIERRE DE SESIÓN
     */
    Route::post('/logout', [UsuariosController::class, 'logout'])->name('logout');
});
