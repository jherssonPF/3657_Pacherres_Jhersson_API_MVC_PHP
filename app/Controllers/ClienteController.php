<?php
namespace App\Controllers;

use App\Models\ClienteModel;

class ClienteController extends BaseController
{
    protected string $singular = 'Cliente';
    protected string $plural = 'clientes';

    public function __construct()
    {
        $this->modelo = new ClienteModel();
        $this->esquema = [
            'nombre'    => ['tipo' => 'string', 'requerido' => true, 'max' => 100],
            'tipo'      => ['tipo' => 'enum', 'valores' => ['persona', 'negocio']],
            'correo'    => ['tipo' => 'email', 'requerido' => true, 'max' => 100],
            'telefono'  => ['tipo' => 'telefono', 'requerido' => true],
            'direccion' => ['tipo' => 'string', 'requerido' => true, 'max' => 120],
        ];
    }
}
