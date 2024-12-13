<?php

use App\Http\Controllers\EventoController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\EstadisticaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\RequerimientoController;
use App\Http\Controllers\MinisterioController;
use App\Http\Controllers\CuentaController;
use App\Http\Controllers\TipoController;
use App\Http\Controllers\UbicacionController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RolController;
use App\Models\Evento;
use Laravel\Fortify\Http\Controllers\RegisteredUserController;
use Illuminate\Http\Request as LaravelRequest;
use DragonCode\Contracts\Cashier\Http\Request as DragonRequest;
use Illuminate\Support\Facades\Route;

Route::get('/events', function () {
    $eventos = Evento::select('id', 'nombre as title', 'fecha_evento as start', 'hora_evento')
        ->get();
    return response()->json($eventos);
});


Route::get('/register-event', function (LaravelRequest $request) {
    $fechaSeleccionada = $request->query('date', null);
    return view('evento.partials.form-evento', ['date' => $fechaSeleccionada, 'evento' => null]);

});

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'),'verified'])
    ->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

     // **Rutas para Ministerios**
     Route::resource('adicionales/ministerios', MinisterioController::class)->names([
      'index' => 'adicionales.ministerios.index',
      'create' => 'adicionales.ministerios.create',
      'store' => 'adicionales.ministerios.store',
      'edit' => 'adicionales.ministerios.edit',
      'update' => 'adicionales.ministerios.update',
      'destroy' => 'adicionales.ministerios.destroy',
    ]);

    // **Rutas para Tipos**
    Route::resource('adicionales/tipos', TipoController::class)->names([
        'index' => 'adicionales.tipos.index',
        'create' => 'adicionales.tipos.create',
        'store' => 'adicionales.tipos.store',
        'edit' => 'adicionales.tipos.edit',
        'update' => 'adicionales.tipos.update',
        'destroy' => 'adicionales.tipos.destroy',
    ]);

    // Rutas para Eventos
    Route::resource('eventos', EventoController::class)->names('evento');
    Route::get('/eventos/json', [EventoController::class, 'getEventos'])->name('eventos.json');
    Route::get('/events', [EventoController::class, 'getEventos'])->name('events.json');
    Route::get('/eventos/create', [EventoController::class, 'create'])->name('evento.create');
    //ruta ver PDF EVENTO
   // Route::get('eventos/{evento}/pdf', [EventoController::class, 'generatePdf'])->name('evento.pdf');
    Route::get('eventos/{id}/pdf', [EventoController::class, 'generarPDF'])->name('eventos.pdf');
    Route::get('evento/{evento_id}/prestamos', [EventoController::class, 'prestamos'])->name('evento.listar_prestamos');
    Route::get('evento/{evento_id}/crear-prestamo', [EventoController::class, 'crearPrestamo'])->name('evento.crear_prestamo');
    Route::post('evento/{evento_id}/store-prestamo', [EventoController::class, 'storePrestamo'])->name('evento.store_prestamo');
    Route::put('eventos/{evento}/prestamos/{prestamo}', [EventoController::class, 'updatePrestamoEvento'])->name('evento.update-prestamo');
    Route::get('eventos/{evento}/prestamos/{prestamo}/devolver', [EventoController::class, 'devolverPrestamo'])->name('evento.devolver-prestamo');

    Route::get('eventos/{evento}/prestamos/{prestamo}/editar', [EventoController::class, 'editPrestamoEvento'])->name('evento.edit-prestamo');
    Route::get('requerimientos/{requerimiento}/prestamos/{prestamo}/editar', [RequerimientoController::class, 'editPrestamoRequerimiento'])->name('requerimiento.edit-prestamo');
    Route::delete('requerimientos/{id}', [RequerimientoController::class, 'destroy'])->name('requerimiento.destroy');
    Route::get('requerimiento/{id}/prestamos', [RequerimientoController::class, 'prestamos'])->name('requerimiento.prestamos');
    Route::put('requerimientos/{requerimiento_id}/prestamos/{prestamo_id}',[RequerimientoController::class, 'updatePrestamoRequerimiento'])->name('requerimiento.update-prestamo');
    Route::get('requerimientos/{requerimiento}/edit', [RequerimientoController::class, 'edit'])->name('requerimiento.edit');

    //Route::get('requerimientos/{id}/prestamos', [RequerimientoController::class, 'prestamos'])->name('requerimiento.prestamos');
    Route::get('requerimiento/{id}/store-prestamos', [RequerimientoController::class, 'prestamos']) ->name('requerimiento.prestamos');
    Route::get('requerimientos/{requerimiento_id}/prestamos/{prestamo_id}/editar', [RequerimientoController::class, 'editPrestamoRequerimiento'])->name('requerimiento.edit-prestamo');

    Route::get('requerimiento/{id}/prestamos', [RequerimientoController::class, 'prestamos'])->name('requerimiento.listar_prestamos');
    Route::get('requerimiento/{id}/crear-prestamo', [RequerimientoController::class, 'crearPrestamo'])->name('requerimiento.crear_prestamo');
    Route::post('requerimiento/{id}/store-prestamo', [RequerimientoController::class, 'storePrestamo'])->name('requerimiento.store_prestamo');
    Route::get('requerimientos/{requerimiento_id}/prestamos/{prestamo_id}/editar', [RequerimientoController::class, 'editPrestamoRequerimiento'])->name('requerimiento.edit-prestamo');
    Route::get('requerimientos/{id}/edit', [RequerimientoController::class, 'edit'])->name('requerimiento.edit');
    Route::resource('requerimientos', RequerimientoController::class);
    Route::delete('requerimientos/{requerimiento}', [RequerimientoController::class, 'destroy'])->name('requerimiento.destroy');
    Route::post('/requerimientos/store', [RequerimientoController::class, 'store'])->name('requerimientos.store');

    // Rutas para Clientes
    Route::resource('clientes', ClienteController::class)->names('cliente');

    // Rutas para Requerimientos
    Route::resource('requerimientos', RequerimientoController::class)->names([
        'index' => 'requerimiento.index',
        'create' => 'requerimiento.create',
        'store' => 'requerimiento.store',
        'update' => 'requerimiento.update',
    ]);
    //RUTA VER pdf req
   // Route::get('requerimientos/{requerimiento}/pdf', [RequerimientoController::class, 'generatePdf'])->name('requerimiento.pdf');
    Route::get('/requerimientos/{id}/pdf', [RequerimientoController::class, 'generarPDF'])->name('requerimientos.pdf');
    Route::post('/requerimientos/{id}', [RequerimientoController::class, 'update'])->name('requerimientos.update');


    // Rutas para Inventarios
    Route::get('productos/inventarios', [InventarioController::class, 'index'])->name('productos.inventario.index');
    Route::get('productos/inventarios/create', [InventarioController::class, 'create'])->name('productos.inventario.create');
    Route::post('productos/inventarios', [InventarioController::class, 'store'])->name('productos.inventario.store');
    Route::get('productos/inventarios/{inventario}/edit', [InventarioController::class, 'edit'])->name('productos.inventario.edit');
    Route::put('productos/inventarios/{inventario}', [InventarioController::class, 'update'])->name('productos.inventario.update');
    Route::delete('productos/inventarios/{inventario}', [InventarioController::class, 'destroy'])->name('productos.inventario.destroy');
    
    // Rutas para Inventarios
    Route::get('/get-inventarios', [InventarioController::class, 'getInventarios']);
    Route::get('/get-inventarios-by-item/{item_id}', [InventarioController::class, 'data']);


    // Rutas para Items dentro de Productos
    Route::get('productos/items', [ItemController::class, 'index'])->name('productos.item.index');
    Route::get('productos/items/create', [ItemController::class, 'create'])->name('productos.item.create');
    Route::post('productos/items', [ItemController::class, 'store'])->name('productos.item.store');
    Route::get('productos/items/{item}/edit', [ItemController::class, 'edit'])->name('productos.item.edit');
    Route::put('productos/items/{item}', [ItemController::class, 'update'])->name('productos.item.update');
    Route::delete('productos/items/{item}', [ItemController::class, 'destroy'])->name('productos.item.destroy');
    
    // Rutas para Ubicaciones
    Route::resource('adicionales/ubicacions', UbicacionController::class)->names([
        'index' => 'adicionales.ubicacions.index',
        'create' => 'adicionales.ubicacions.create',
        'store' => 'adicionales.ubicacions.store',
        'edit' => 'adicionales.ubicacions.edit',
        'update' => 'adicionales.ubicacions.update',
        'destroy' => 'adicionales.ubicacions.destroy',
    ]);

    // Rutas para Cuentas Bancarias
    Route::resource('adicionales/cuentas', CuentaController::class)->names([
        'index' => 'adicionales.cuentas.index',
        'create' => 'adicionales.cuentas.create',
        'store' => 'adicionales.cuentas.store',
        'edit' => 'adicionales.cuentas.edit',
        'update' => 'adicionales.cuentas.update',
        'destroy' => 'adicionales.cuentas.destroy',
    ]);

    //rutas estadisticas 
    Route::get('/estadisticas', [App\Http\Controllers\EstadisticaController::class, 'index'])->name('estadisticas');
    Route::get('/eventos', [App\Http\Controllers\EventoController::class, 'index'])->name('evento.index');
    Route::get('/ministerios', [App\Http\Controllers\MinisterioController::class, 'index'])->name('ministerio.index');
    Route::get('/ambientes', [App\Http\Controllers\UbicacionController::class, 'index'])->name('ubicacion.index');
    Route::get('/estadisticas/grafico/ingresos', [EstadisticaController::class, 'getIngresosPorMes']);
    Route::get('/estadisticas/grafico/items', [EstadisticaController::class, 'getItemsMasUsados']);
    Route::get('/estadisticas/grafico/ambientes', [EstadisticaController::class, 'getAmbientesMasUsados']);
    Route::get('/estadisticas/grafico/ministerios', [EstadisticaController::class, 'getMinisteriosMasUsados']);
    //rutas reportes por mes eventos y requerimientos
    Route::get('/reportes/eventos', [EventoController::class, 'reportesPorMes'])->name('reportes.eventos');
    Route::get('/reportes/requerimientos', [RequerimientoController::class, 'reportesPorMes'])->name('reportes.requerimientos');
    //ruta para items mas usados 
    Route::get('/reportes/items-mas-usados', [EstadisticaController::class, 'getItemsMasUsados'])->name('reportes.items-mas-usados');
    //rutas para reportes de estadisticas
    Route::get('reportes/items-mas-usados/pdf', [ReporteController::class, 'generarPDFItems'])->name('reportes.items-mas-usados.pdf');
    Route::get('reportes/eventos/pdf', [ReporteController::class, 'generarPDFEventos'])->name('reportes.eventos.pdf');
    Route::get('reportes/requerimientos/pdf', [ReporteController::class, 'generarPDFRequerimientos'])->name('reportes.requerimientos.pdf');
    //Roles
    Route::resource('eventos', EventoController::class)->names('evento');
    
    //users

    Route::get('/users', [UserController::class, 'index'])->name('user.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/users', [UserController::class, 'store'])->name('user.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('user.destroy');
    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('user.toggle-status');
    
    // routes/web.php
    Route::get('/custom-register', [RegisteredUserController::class, 'create'])->middleware('guest')->name('register');

    Route::post('/custom-register', [RegisteredUserController::class, 'store'])->middleware('guest'); 

});
