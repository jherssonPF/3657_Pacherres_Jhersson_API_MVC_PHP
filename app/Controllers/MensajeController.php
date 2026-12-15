<?php
namespace App\Controllers;

use App\Models\MensajeModel;

class MensajeController extends BaseController
{
    protected string $singular = 'Mensaje';
    protected string $plural = 'mensajes';

    public function __construct()
    {
        $this->modelo = new MensajeModel();
        $this->esquema = [
            'id_servicio'      => ['tipo' => 'int', 'nulable' => true],
            'id_usuario'       => ['tipo' => 'int', 'nulable' => true],
            'nombre_remitente' => ['tipo' => 'string', 'requerido' => true, 'max' => 100],
            'correo_remitente' => ['tipo' => 'email', 'requerido' => true, 'max' => 100],
            'asunto'           => ['tipo' => 'string', 'requerido' => true, 'max' => 100],
            'mensaje'          => ['tipo' => 'string', 'requerido' => true, 'max' => 300],
            'estado'           => ['tipo' => 'enum', 'valores' => ['nuevo', 'leido', 'respondido']],
        ];
    }
}
