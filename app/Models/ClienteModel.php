<?php
namespace App\Models;

class ClienteModel extends BaseModel
{
    protected string $tabla = 'cliente';
    protected string $pk = 'id_cliente';
    protected array $columnas = ['nombre', 'tipo', 'correo', 'telefono', 'direccion'];
    protected array $seleccion = ['id_cliente', 'nombre', 'tipo', 'correo', 'telefono', 'direccion', 'fecha_registro'];
}
