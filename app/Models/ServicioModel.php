<?php
namespace App\Models;

class ServicioModel extends BaseModel
{
    protected string $tabla = 'servicio';
    protected string $pk = 'id_servicio';
    protected array $columnas = ['id_categoria', 'nombre', 'descripcion', 'tipo', 'precio_referencial', 'visible'];
    protected array $seleccion = ['id_servicio', 'id_categoria', 'nombre', 'descripcion', 'tipo', 'precio_referencial', 'visible'];
}
