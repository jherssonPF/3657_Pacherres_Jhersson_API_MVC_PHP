<?php
// Definicion de endpoints. Cada modulo tiene las mismas rutas CRUD.
use App\Controllers\CategoriaController;
use App\Controllers\ClienteController;
use App\Controllers\EstadoController;
use App\Controllers\FichaController;
use App\Controllers\MensajeController;
use App\Controllers\ServicioController;
use App\Controllers\UsuarioController;

$router->get('/api/estado', [EstadoController::class, 'estado']);

function crud(\Core\Router $router, string $base, string $controlador): void
{
    $router->get($base, [$controlador, 'listar']);
    $router->post($base, [$controlador, 'crear']);
    $router->get("$base/{id}", [$controlador, 'obtener']);
    $router->put("$base/{id}", [$controlador, 'actualizar']);
    $router->patch("$base/{id}", [$controlador, 'actualizar']);
    $router->delete("$base/{id}", [$controlador, 'eliminar']);
}

crud($router, '/api/usuarios', UsuarioController::class);
crud($router, '/api/categorias', CategoriaController::class);
crud($router, '/api/servicios', ServicioController::class);
crud($router, '/api/clientes', ClienteController::class);
crud($router, '/api/mensajes', MensajeController::class);

// /resumen debe registrarse antes de /{id} para que no se confunda con un identificador.
$router->get('/api/fichas/resumen', [FichaController::class, 'resumen']);
crud($router, '/api/fichas', FichaController::class);
