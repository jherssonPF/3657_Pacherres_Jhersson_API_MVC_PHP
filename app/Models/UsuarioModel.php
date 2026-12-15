<?php
namespace App\Models;

class UsuarioModel extends BaseModel
{
    protected string $tabla = 'usuario';
    protected string $pk = 'id_usuario';
    protected array $columnas = ['nombre', 'correo', 'clave', 'rol', 'estado'];
    protected array $seleccion = ['id_usuario', 'nombre', 'correo', 'rol', 'estado'];
}
