<?php
namespace App\Controllers;

use App\Models\ServicioModel;

class ServicioController extends BaseController
{
    protected string $singular = 'Servicio';
    protected string $plural = 'servicios';

    public function __construct()
    {
        $this->modelo = new ServicioModel();
        $this->esquema = [
            'id_categoria'       => ['tipo' => 'int', 'requerido' => true],
            'nombre'             => ['tipo' => 'string', 'requerido' => true, 'max' => 100],
            'descripcion'        => ['tipo' => 'string', 'requerido' => true, 'max' => 200],
            'tipo'               => ['tipo' => 'enum', 'valores' => ['servicio', 'idea']],
            'precio_referencial' => ['tipo' => 'decimal', 'nulable' => true],
            'visible'            => ['tipo' => 'bool01'],
        ];
    }
}
