<?php
namespace App\Models;

class CategoriaModel extends BaseModel
{
    protected string $tabla = 'categoria_servicio';
    protected string $pk = 'id_categoria';
    protected array $columnas = ['nombre', 'descripcion'];
    protected array $seleccion = ['id_categoria', 'nombre', 'descripcion'];
}
