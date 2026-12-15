<?php
// Acceso al metodo, la ruta y el cuerpo JSON de la solicitud.
namespace Core;

class Request
{
    public static function metodo(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    // Devuelve la ruta que empieza en /api (sin importar la carpeta donde este el proyecto).
    public static function ruta(): string
    {
        $ruta = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $pos = strpos($ruta, '/api');
        $ruta = $pos === false ? $ruta : substr($ruta, $pos);
        return rtrim($ruta, '/') ?: '/';
    }

    public static function cuerpo(): array
    {
        $crudo = file_get_contents('php://input');
        if ($crudo === false || trim($crudo) === '') {
            return [];
        }
        try {
            $datos = json_decode($crudo, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            Response::fallo(400, 'El cuerpo de la solicitud no es un JSON valido');
        }
        return is_array($datos) ? $datos : [];
    }
}
