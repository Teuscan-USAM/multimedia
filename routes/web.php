<?php

use App\Http\Controllers\InicioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dashboard;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\IglesiasController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\CatalogoDepartamentosController;
use App\Http\Controllers\DepartamentosController;
use App\Http\Controllers\CategoriasController;
use App\Http\Controllers\IngresosController;
use App\Http\Controllers\EgresosController;
use App\Http\Controllers\ReportesController;
use App\Http\Controllers\AnunciosController;
use App\Http\Controllers\CampamentoController;
use Illuminate\Support\Facades\Route;

// Crear un usuario admin (solo usar una vez en un entorno nuevo)
Route::get('/crear-admin', [AuthController::class, 'crearAdmin'])->name('seed.admin');

// Página pública de inicio (anuncios)
Route::get('/', [InicioController::class, 'index'])->name('inicio.index');
Route::get('/jovenes', [InicioController::class, 'jovenes'])->name('inicio.jovenes');
Route::get('/escuela-dominical', [InicioController::class, 'escueladominical'])->name('inicio.escueladominical');
Route::get('/anuncios/{anuncio}/imagen', ['App\\Http\\Controllers\\AnunciosController', 'image'])->name('anuncios.image');
Route::get('/campamento', [CampamentoController::class, 'create'])->name('campamento.formulario');
Route::post('/campamento', [CampamentoController::class, 'store'])->name('campamento.inscribir');

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/logear', [AuthController::class, 'logear'])->name('logear');


// =========================
// 🔒 Rutas con autenticación
// =========================
Route::middleware('auth')->group(function () {
    Route::get('/home', [Dashboard::class, 'index'])->name('home');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    // 👤 Perfil del usuario autenticado
    Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil');
    Route::post('/perfil/update', [PerfilController::class, 'update'])->name('perfil.update');
    Route::post('/perfil/password', [PerfilController::class, 'updatePassword'])->name('perfil.password');

    Route::prefix('reportes')->group(function () {
        Route::get('/', [ReportesController::class, 'index'])->name('reportes.index');

        Route::middleware('Checkrol:pastor,miembro')->group(function () {
            Route::get('/finanzas', [ReportesController::class, 'finanzas'])->name('reportes.finanzas');
            Route::get('/finanzas/pdf', [ReportesController::class, 'finanzasPdf'])->name('reportes.finanzas.pdf');
        });

        Route::middleware('Checkrol:admin')->group(function () {
            Route::get('/categorias', [ReportesController::class, 'categorias'])->name('reportes.categorias');
            Route::get('/departamentos', [ReportesController::class, 'departamentos'])->name('reportes.departamentos');
            Route::get('/iglesias', [ReportesController::class, 'iglesias'])->name('reportes.iglesias');
        });
    });
});

// =====================================================
// 🏛️ Módulos del sistema de iglesias/finanzas
// =====================================================
Route::middleware(['auth', 'Checkrol:admin'])->group(function () {
    Route::get('/campamento/inscripciones', [CampamentoController::class, 'index'])->name('campamento.index');
    Route::get('/campamento/inscripciones/alergias/pdf', [CampamentoController::class, 'allergiesPdf'])->name('campamento.alergias.pdf');
    Route::get('/campamento/inscripciones/staff-2026', [CampamentoController::class, 'staff2026'])->name('campamento.staff2026');
    Route::get('/campamento/inscripciones/iglesia/pdf', [CampamentoController::class, 'churchPdf'])->name('campamento.iglesia.pdf');
    Route::get('/campamento/inscripciones/mujeres', [CampamentoController::class, 'mujeres'])->name('campamento.mujeres');
    Route::get('/campamento/inscripciones/hombres', [CampamentoController::class, 'hombres'])->name('campamento.hombres');
    Route::get('/campamento/inscripciones/{inscripcion}/editar', [CampamentoController::class, 'edit'])->name('campamento.edit');
    Route::put('/campamento/inscripciones/{inscripcion}', [CampamentoController::class, 'update'])->name('campamento.update');
    Route::delete('/campamento/inscripciones/{inscripcion}', [CampamentoController::class, 'destroy'])->name('campamento.destroy');
    Route::get('/campamento/inscripciones/{inscripcion}', [CampamentoController::class, 'show'])->name('campamento.show');

    Route::get('/anuncios', ['App\\Http\\Controllers\\AnunciosController', 'index'])->name('anuncios.index');
    Route::get('/anuncios/create', ['App\\Http\\Controllers\\AnunciosController', 'create'])->name('anuncios.create');
    Route::get('/anuncios/escuela-dominical', ['App\\Http\\Controllers\\AnunciosController', 'escuelaDominical'])->name('anuncios.escuela.index');
    Route::get('/anuncios/escuela-dominical/create', ['App\\Http\\Controllers\\AnunciosController', 'createEscuelaDominical'])->name('anuncios.escuela.create');
    Route::post('/anuncios', ['App\\Http\\Controllers\\AnunciosController', 'store'])->name('anuncios.store');
    Route::delete('/anuncios/{anuncio}', ['App\\Http\\Controllers\\AnunciosController', 'destroy'])->name('anuncios.destroy');

    // Iglesias (admin)
    Route::prefix('iglesias')->group(function () {
        Route::get('/', [IglesiasController::class, 'index'])->name('iglesias.index');
        Route::get('/create', [IglesiasController::class, 'create'])->name('iglesias.create');
        Route::post('/store', [IglesiasController::class, 'store'])->name('iglesias.store');
        Route::get('/edit/{id}', [IglesiasController::class, 'edit'])->name('iglesias.edit');
        Route::put('/update/{id}', [IglesiasController::class, 'update'])->name('iglesias.update');
        Route::delete('/destroy/{id}', [IglesiasController::class, 'destroy'])->name('iglesias.destroy');
    });

    // Usuarios (admin): crear pastores/miembros + asignaciones + activar/desactivar
    Route::prefix('usuarios')->group(function () {
        Route::get('/', [UsuariosController::class, 'index'])->name('usuarios.index');
        Route::get('/create', [UsuariosController::class, 'create'])->name('usuarios.create');
        Route::post('/store', [UsuariosController::class, 'store'])->name('usuarios.store');
        Route::get('/edit/{id}', [UsuariosController::class, 'edit'])->name('usuarios.edit');
        Route::put('/update/{id}', [UsuariosController::class, 'update'])->name('usuarios.update');
        Route::post('/reset-password/{id}', [UsuariosController::class, 'resetPassword'])->name('usuarios.reset-password');
        Route::get('/cambiar-estado/{id}/{estado}', [UsuariosController::class, 'estado'])->name('usuarios.estado');
        Route::post('/asignar-iglesias/{id}', [UsuariosController::class, 'asignarIglesias'])->name('usuarios.asignar.iglesias');
    });

    Route::prefix('catalogo-departamentos')->group(function () {
        Route::get('/', [CatalogoDepartamentosController::class, 'index'])->name('catalogo-departamentos.index');
        Route::get('/create', [CatalogoDepartamentosController::class, 'create'])->name('catalogo-departamentos.create');
        Route::post('/store', [CatalogoDepartamentosController::class, 'store'])->name('catalogo-departamentos.store');
        Route::get('/habilitaciones', [CatalogoDepartamentosController::class, 'habilitaciones'])->name('catalogo-departamentos.habilitaciones');
        Route::post('/habilitaciones', [CatalogoDepartamentosController::class, 'guardarHabilitaciones'])->name('catalogo-departamentos.habilitaciones.guardar');
        Route::get('/edit/{id}', [CatalogoDepartamentosController::class, 'edit'])->name('catalogo-departamentos.edit');
        Route::put('/update/{id}', [CatalogoDepartamentosController::class, 'update'])->name('catalogo-departamentos.update');
        Route::delete('/destroy/{id}', [CatalogoDepartamentosController::class, 'destroy'])->name('catalogo-departamentos.destroy');
    });
});

Route::middleware(['auth', 'Checkrol:pastor'])->group(function () {
    // Departamentos (pastor)
    Route::prefix('departamentos')->group(function () {
        Route::get('/', [DepartamentosController::class, 'index'])->name('departamentos.index');
        Route::get('/edit/{id}', [DepartamentosController::class, 'edit'])->name('departamentos.edit');
        Route::put('/update/{id}', [DepartamentosController::class, 'update'])->name('departamentos.update');
        Route::post('/asignar-miembro/{id}', [DepartamentosController::class, 'asignarMiembro'])->name('departamentos.asignar.miembro');
    });
});

Route::middleware(['auth', 'Checkrol:admin,pastor'])->group(function () {
    // Categorías (admin/pastor): consulta y administración existente
    Route::prefix('categorias')->group(function () {
        Route::get('/', [CategoriasController::class, 'index'])->name('categorias.index');
        Route::get('/edit/{id}', [CategoriasController::class, 'edit'])->name('categorias.edit');
        Route::put('/update/{id}', [CategoriasController::class, 'update'])->name('categorias.update');
        Route::delete('/destroy/{id}', [CategoriasController::class, 'destroy'])->name('categorias.destroy');
    });
});

Route::middleware(['auth', 'Checkrol:admin'])->group(function () {
    // Solo el administrador puede crear categorías de ingresos y egresos.
    Route::get('/categorias/create', [CategoriasController::class, 'create'])->name('categorias.create');
    Route::post('/categorias/store', [CategoriasController::class, 'store'])->name('categorias.store');
});

Route::middleware(['auth', 'Checkrol:miembro'])->group(function () {
    // Ingresos (solo miembro de su depto)
    Route::prefix('ingresos')->group(function () {
        Route::get('/', [IngresosController::class, 'index'])->name('ingresos.index');
        Route::get('/create', [IngresosController::class, 'create'])->name('ingresos.create');
        Route::post('/store', [IngresosController::class, 'store'])->name('ingresos.store');
        Route::get('/edit/{id}', [IngresosController::class, 'edit'])->name('ingresos.edit');
        Route::put('/update/{id}', [IngresosController::class, 'update'])->name('ingresos.update');
        Route::delete('/destroy/{id}', [IngresosController::class, 'destroy'])->name('ingresos.destroy');
    });

    // Egresos (solo miembro de su depto)
    Route::prefix('egresos')->group(function () {
        Route::get('/', [EgresosController::class, 'index'])->name('egresos.index');
        Route::get('/create', [EgresosController::class, 'create'])->name('egresos.create');
        Route::post('/store', [EgresosController::class, 'store'])->name('egresos.store');
        Route::get('/edit/{id}', [EgresosController::class, 'edit'])->name('egresos.edit');
        Route::put('/update/{id}', [EgresosController::class, 'update'])->name('egresos.update');
        Route::delete('/destroy/{id}', [EgresosController::class, 'destroy'])->name('egresos.destroy');
    });
});
