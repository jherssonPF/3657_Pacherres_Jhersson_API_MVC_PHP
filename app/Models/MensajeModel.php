<?php
namespace App\Models;

class MensajeModel extends BaseModel
{
    protected string $tabla = 'mensaje_contacto';
    protected string $pk = 'id_mensaje';
    protected array $columnas = ['id_servicio', 'id_usuario', 'nombre_remitente', 'correo_remitente', 'asunto', 'mensaje', 'estado'];
    protected array $seleccion = ['id_mensaje', 'id_servicio', 'id_usuario', 'nombre_remitente', 'correo_remitente', 'asunto', 'mensaje', 'fecha_envio', 'estado'];
}
