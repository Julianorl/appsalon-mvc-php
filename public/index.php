<?php 

require_once __DIR__ . '/../includes/app.php';

use Controllers\adminControllers;
use Controllers\APIcontrollers;
use Controllers\citacontrollers;
use Controllers\logincontrollers;
use Controllers\servicioController;
use MVC\Router;
$router = new Router();

//iniciar sesion

$router->get('/', [logincontrollers::class, 'login']);
$router->post('/', [logincontrollers::class, 'login']);
$router->get('/logout', [logincontrollers::class, 'logout']);

//recuperar paswword
$router->get('/olvide', [logincontrollers::class, 'olvide']);
$router->post('/olvide', [logincontrollers::class, 'olvide']);
$router->get('/recuperar', [logincontrollers::class, 'recuperar']);
$router->post('/recuperar', [logincontrollers::class, 'recuperar']);

// Crear cuenta
$router->get('/crear-cuenta', [logincontrollers::class, 'crear']);
$router->post('/crear-cuenta', [logincontrollers::class, 'crear']);

// Confirmar cuenta
$router->get('/confirmar-cuenta', [logincontrollers::class, 'confirmar']);
    // Mensaje
    $router->get('/mensaje', [logincontrollers::class, 'mensaje']);

//Area privada
$router->get('/cita',[CitaControllers::class, 'index']);
$router->get('/admin',[adminControllers::class, 'index']);

//API citas 
$router->get('/api/servicios', [APIcontrollers::class, 'index']);
$router->post('/api/citas', [APIcontrollers::class, 'guardar']);
$router->post('/api/eliminar', [APIcontrollers::class, 'eliminar']);

//CRUD de servicios
$router->get('/servicios', [servicioController::class, 'index']);
$router->get('/servicios/crear', [servicioController::class, 'crear']);
$router->post('/servicios/crear', [servicioController::class, 'crear']);
$router->get('/servicios/actualizar', [servicioController::class, 'actualizar']);
$router->post('/servicios/actualizar', [servicioController::class,'actualizar']);
$router->post('/servicios/eliminar', [servicioController::class, 'eliminar']);



// Comprueba y valida las rutas, que existan y les asigna las funciones del Controlador
$router->comprobarRutas();