<?php
// Front controller: todas las solicitudes pasan por aqui.
// Flujo: index.php -> Router -> Controlador -> Modelo -> Base de datos -> Respuesta JSON.
declare(strict_types=1);

$raiz = dirname(__DIR__);

// Autocarga de clases (usa Composer si esta instalado; si no, una carga simple por namespace).
if (is_file($raiz . '/vendor/autoload.php')) {
    require $raiz . '/vendor/autoload.php';
} else {
    spl_autoload_register(function (string $clase) use ($raiz): void {
        $mapa = ['App\\' => '/app/', 'Core\\' => '/core/', 'Config\\' => '/config/'];
        foreach ($mapa as $prefijo => $carpeta) {
            if (str_starts_with($clase, $prefijo)) {
                $archivo = $raiz . $carpeta . str_replace('\\', '/', substr($clase, strlen($prefijo))) . '.php';
                if (is_file($archivo)) {
                    require $archivo;
                }
            }
        }
    });
}
require_once $raiz . '/config/database.php';

use Core\Cors;
use Core\Env;
use Core\Request;
use Core\Response;
use Core\Router;

Env::cargar($raiz . '/.env');
Cors::aplicar();

$router = new Router();
require $raiz . '/routes/api.php';

try {
    $router->despachar(Request::metodo(), Request::ruta());
} catch (PDOException $e) {
    // Traduce errores de MySQL a respuestas HTTP comprensibles, sin exponer detalles internos.
    $codigo = (int) ($e->errorInfo[1] ?? 0);
    match (true) {
        $codigo === 1062 => Response::fallo(409, 'Ya existe un registro con ese valor unico (por ejemplo, un correo o nombre repetido)'),
        $codigo === 1452 => Response::fallo(400, 'Alguno de los identificadores relacionados (clave foranea) no existe'),
        $codigo === 1451 => Response::fallo(409, 'No se puede eliminar: el registro esta relacionado con otros registros'),
        $codigo === 3819 => Response::fallo(400, 'Un valor enviado no cumple las restricciones de la base de datos'),
        in_array($codigo, [1406, 1292, 1366], true) => Response::fallo(400, 'Un valor enviado no tiene el formato o la longitud permitida'),
        ($e->errorInfo[0] ?? '') === '45000' => Response::fallo(400, (string) ($e->errorInfo[2] ?? 'Error de validacion')),
        default => (function () use ($e) {
            error_log('Error interno: ' . $e->getMessage());
            Response::fallo(500, 'Error interno del servidor');
        })(),
    };
} catch (Throwable $e) {
    error_log('Error interno: ' . $e->getMessage());
    Response::fallo(500, 'Error interno del servidor');
}
