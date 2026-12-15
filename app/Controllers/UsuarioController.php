<?php
namespace App\Controllers;

use App\Models\UsuarioModel;

class UsuarioController extends BaseController
{
    protected string $singular = 'Usuario';
    protected string $plural = 'usuarios';

    public function __construct()
    {
        $this->modelo = new UsuarioModel();
        $this->esquema = [
            'nombre' => ['tipo' => 'string', 'requerido' => true, 'max' => 80],
            'correo' => ['tipo' => 'email', 'requerido' => true, 'max' => 100],
            'clave'  => ['tipo' => 'string', 'requerido' => true, 'min' => 6, 'max' => 100],
            'rol'    => ['tipo' => 'enum', 'valores' => ['administrador', 'tecnico', 'asistente']],
            'estado' => ['tipo' => 'bool01'],
        ];
    }

    // La clave se guarda como SHA-256 (igual que SHA2(clave, 256) en el script SQL de la PA3).
    protected function preparar(array &$datos): void
    {
        if (isset($datos['clave'])) {
            $datos['clave'] = hash('sha256', $datos['clave']);
        }
    }
}
