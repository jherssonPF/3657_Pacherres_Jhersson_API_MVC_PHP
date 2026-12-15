<?php
namespace App\Controllers;

use Core\Response;

class EstadoController
{
    public function estado(array $p = []): void
    {
        Response::ok(200, 'API del portafolio de servicio tecnico (PHP - MVC)', [
            'modulos' => ['usuarios', 'categorias', 'servicios', 'clientes', 'mensajes', 'fichas'],
        ]);
    }
}
