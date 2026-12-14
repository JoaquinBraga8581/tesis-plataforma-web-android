<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CrudController;
use App\Http\Controllers\serviciosController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\MercadoPagoController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\NoticiaController;
use App\Http\Controllers\CrearController;
use App\Http\Controllers\GoogleCalendarController;
use Illuminate\Http\Request;
use Cloudinary\Cloudinary;

// Rutas públicas
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/servicios', [ServicioController::class, 'servicios'])->name('servicios');
Route::get('/producto/{id}', [ServicioController::class, 'show'])->name('servicios.show');
Route::get('/noticia', [NoticiaController::class, 'noticia'])->name('noticia');
Route::get('/noticias/{noticia}', [NoticiaController::class, 'show'])->name('noticias.show');

// Rutas de autenticación
Auth::routes();
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Google OAuth
Route::get('/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Mercado Pago - Rutas públicas (solo las que necesita el usuario)
Route::get('/mercadopago/success', [MercadoPagoController::class, 'success'])->name('mercado_pago.success');
Route::get('/mercadopago/failure', [MercadoPagoController::class, 'failure'])->name('mercado_pago.failure');
Route::get('/mercadopago/pending', [MercadoPagoController::class, 'pending'])->name('mercado_pago.pending');

// RUTAS PROTEGIDAS POR AUTENTICACIÓN
Route::middleware(['auth'])->group(function () {
    // Campus y cursos
    Route::get('/campus', [CursoController::class, 'cursos'])->name('campus');

    // Resources
    Route::resource('usuarios', UsuarioController::class);
    Route::resource('cursos', CursoController::class);
    Route::resource('productos', ProductoController::class);

    // Google Calendar
    Route::get('/auth/google-calendar', [GoogleCalendarController::class, 'redirectToGoogle'])->name('google.calendar.auth');
    Route::get('/auth/google-calendar/callback', [GoogleCalendarController::class, 'handleGoogleCallback'])->name('google.calendar.callback');
    Route::post('/calendar/create-event', [GoogleCalendarController::class, 'createEvent'])->name('google.calendar.create');

    // Perfil
    Route::get('/perfil', [PerfilController::class, 'perfil'])->name('perfil');
    Route::get('/perfil/editar', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::post('/perfil/actualizar', [PerfilController::class, 'update'])->name('perfil.update');
    Route::post('/perfil/foto', [PerfilController::class, 'updatePhoto'])->name('perfil.photo');

    // ABM
    Route::get('/abm', [CrudController::class, 'index'])->name('abm');

    // Cursos
    Route::get('/abm/cursos/{curso}/clases', [CrudController::class, 'getClasesCurso'])->name('abm.cursos.clases');
    Route::get('/abm/cursos/{curso}/usuarios', [CrudController::class, 'getUsuariosCurso'])->name('abm.cursos.usuarios');
    Route::post('/abm/cursos/asignar-usuario', [CrudController::class, 'asignarUsuarioACurso'])->name('abm.cursos.asignar.usuario');
    Route::post('/abm/cursos/remover-usuario', [CrudController::class, 'removerUsuarioDeCurso'])->name('abm.cursos.remover.usuario');
    Route::put('/abm/cursos/{id}', [CrudController::class, 'updateCurso'])->name('abm.cursos.update');
    Route::delete('/abm/cursos/{id}', [CrudController::class, 'destroyCurso'])->name('abm.cursos.destroy');

    // Clases
    Route::get('/abm/clases/{cursoId}', [CrudController::class, 'getClasesCurso'])->name('abm.clases.getCurso');
    Route::post('/abm/clases', [CrudController::class, 'storeClase'])->name('abm.clases.store');
    Route::post('/abm/clases/{id}', [CrudController::class, 'updateClase'])->name('abm.clases.update');
    Route::delete('/abm/clases/{id}', [CrudController::class, 'destroyClase'])->name('abm.clases.destroy');

    // Productos
    Route::put('/abm/productos/{id}', [CrudController::class, 'updateProducto'])->name('abm.productos.update');
    Route::delete('/abm/productos/{id}', [CrudController::class, 'destroyProducto'])->name('abm.productos.destroy');

    // Usuarios
    Route::put('/abm/usuarios/{id}', [CrudController::class, 'updateUsuario'])->name('abm.usuarios.update');
    Route::delete('/abm/usuarios/{id}', [CrudController::class, 'destroyUsuario'])->name('abm.usuarios.destroy');

    // Crear contenido
    Route::get('/crear/{tipo?}', [CrearController::class, 'crear'])->name('contenido.crear');
    Route::post('/crear/producto', [CrearController::class, 'storeProducto'])->name('contenido.store.producto');
    Route::post('/crear/noticia', [CrearController::class, 'storeNoticia'])->name('contenido.store.noticia');

    // Mercado Pago (solo crear preferencia, protegido por auth)
    Route::post('/mercadopago/preference', [MercadoPagoController::class, 'createPaymentPreference'])->name('mercado_pago.preference');
});
