<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ---------------------------------------------------------------------
// Públicas (invitados)
// ---------------------------------------------------------------------
$routes->get('login', 'AuthController::index');
$routes->post('login', 'AuthController::login');
$routes->get('registro', 'AuthController::registro');
$routes->post('registro', 'AuthController::guardarRegistro');

// ---------------------------------------------------------------------
// Autenticadas: administrador y usuario (ciudadano)
// ---------------------------------------------------------------------
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->post('logout', 'AuthController::logout');

    // Consultas
    $routes->get('consultar-rutas', 'ConsultaController::rutas');
    $routes->get('ruta-recorrido/(:num)', 'ConsultaController::recorrido/$1');
    $routes->get('consultar-estaciones', 'ConsultaController::estaciones');

    // Incidencias del ciudadano
    $routes->get('reportes/create', 'ReporteController::create');
    $routes->post('reportes/store', 'ReporteController::store');
    $routes->get('mis-reportes', 'ReporteController::misReportes');
});

// ---------------------------------------------------------------------
// Solo administrador. Toda acción que modifica datos es POST (con CSRF).
// ---------------------------------------------------------------------
$routes->group('', ['filter' => 'admin'], static function ($routes) {
    // Gestión de incidencias
    $routes->get('reportes', 'ReporteController::index');
    $routes->post('reportes/cambiar-estado/(:num)', 'ReporteController::cambiarEstado/$1');

    // Rutas
    $routes->get('rutas', 'RutaController::index');
    $routes->get('rutas/create', 'RutaController::create');
    $routes->post('rutas/store', 'RutaController::store');
    $routes->get('rutas/edit/(:num)', 'RutaController::edit/$1');
    $routes->post('rutas/update/(:num)', 'RutaController::update/$1');
    $routes->post('rutas/delete/(:num)', 'RutaController::delete/$1');

    // Estaciones
    $routes->get('estaciones', 'EstacionController::index');
    $routes->get('estaciones/create', 'EstacionController::create');
    $routes->post('estaciones/store', 'EstacionController::store');
    $routes->get('estaciones/edit/(:num)', 'EstacionController::edit/$1');
    $routes->post('estaciones/update/(:num)', 'EstacionController::update/$1');
    $routes->post('estaciones/delete/(:num)', 'EstacionController::delete/$1');

    // Unidades
    $routes->get('unidades', 'UnidadController::index');
    $routes->get('unidades/estado', 'UnidadController::estado');
    $routes->post('unidades/iniciar/(:num)', 'UnidadController::iniciar/$1');
    $routes->get('unidades/create', 'UnidadController::create');
    $routes->post('unidades/store', 'UnidadController::store');
    $routes->get('unidades/edit/(:num)', 'UnidadController::edit/$1');
    $routes->post('unidades/update/(:num)', 'UnidadController::update/$1');
    $routes->post('unidades/delete/(:num)', 'UnidadController::delete/$1');
    $routes->post('expresos/enviar-congestion', 'DashboardController::enviarExpresos');

    // Módulo de expresos
    $routes->get('expresos', 'ExpresoController::index');
    $routes->post('expresos/reubicar/(:num)', 'ExpresoController::reubicar/$1');
    $routes->post('expresos/enviar/(:num)', 'ExpresoController::enviar/$1');

    // Asignación ruta - estación
    $routes->get('ruta-estacion', 'RutaEstacionController::index');
    $routes->get('ruta-estacion/create', 'RutaEstacionController::create');
    $routes->post('ruta-estacion/store', 'RutaEstacionController::store');
    $routes->get('ruta-estacion/edit/(:num)', 'RutaEstacionController::edit/$1');
    $routes->post('ruta-estacion/update/(:num)', 'RutaEstacionController::update/$1');
    $routes->post('ruta-estacion/delete/(:num)', 'RutaEstacionController::delete/$1');
});
