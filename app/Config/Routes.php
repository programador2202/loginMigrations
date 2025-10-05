<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('buscador', 'SuperHeroController::index');
$routes->get('superheroes/exportPdf', 'SuperHeroController::exportPdf');


$routes->get('buscador2', 'HeroAtributeController::index');
$routes->get('HeroAtribute/exportpdf', 'HeroAtributeController::exportPdf');

$routes->get('buscador3', 'PowerController::index');
$routes->get('power/exportPdf', 'PowerController::exportPdf');

$routes->get('buscador4', 'BuscadorFController::index');
$routes->post('/reporte/generar', 'BuscadorFController::generarReporte');

$routes->get('reportes', 'PublisherController::index');
$routes->post('api/getdatainforme3', 'PublisherController::getDataInforme3');

$routes->get('api/getPromedioPeso', 'PesoController::getPromedioPeso');

$routes->get('Pesos', 'PesoController::index');

$routes->post('/login', 'UsuarioController::login');
