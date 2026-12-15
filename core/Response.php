<?php
// Formato unico para las respuestas JSON de la API.
namespace Core;

class Response
{
    public static function ok(int $codigo, string $mensaje, mixed $datos = null): never
    {
        $cuerpo = ['ok' => true, 'mensaje' => $mensaje];
        if ($datos !== null) {
            $cuerpo['datos'] = $datos;
        }
        self::enviar($codigo, $cuerpo);
    }

    public static function fallo(int $codigo, string $mensaje, array $errores = []): never
    {
        $cuerpo = ['ok' => false, 'mensaje' => $mensaje];
        if ($errores) {
            $cuerpo['errores'] = array_values($errores);
        }
        self::enviar($codigo, $cuerpo);
    }

    private static function enviar(int $codigo, array $cuerpo): never
    {
        http_response_code($codigo);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($cuerpo, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}
