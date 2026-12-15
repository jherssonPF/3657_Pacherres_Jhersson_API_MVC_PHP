<?php
namespace App\Controllers;

use App\Models\CategoriaModel;

class CategoriaController extends BaseController
{
    protected string $singular = 'Categoria';
    protected string $plural = 'categorias';

    public function __construct()
    {
        $this->modelo = new CategoriaModel();
        $this->esquema = [
            'nombre'      => ['tipo' => 'string', 'requerido' => true, 'max' => 50],
            'descripcion' => ['tipo' => 'string', 'nulable' => true, 'max' => 150],
        ];
    }
}
