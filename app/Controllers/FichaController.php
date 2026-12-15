<?php
namespace App\Controllers;

use App\Models\FichaModel;

class FichaController extends BaseController
{
    protected string $singular = 'Ficha de diagnostico';
    protected string $plural = 'fichas de diagnostico';

    public function __construct()
    {
        $this->modelo = new FichaModel();
        $this->esquema = [
            'id_cliente'         => ['tipo' => 'int', 'requerido' => true],
            'id_servicio'        => ['tipo' => 'int', 'requerido' => true],
            'id_usuario'         => ['tipo' => 'int', 'requerido' => true],
            'equipo'             => ['tipo' => 'string', 'requerido' => true, 'max' => 80],
            'problema_reportado' => ['tipo' => 'string', 'requerido' => true, 'max' => 200],
            'revision_realizada' => ['tipo' => 'string', 'nulable' => true, 'max' => 200],
            'costo'              => ['tipo' => 'decimal'],
            'estado'             => ['tipo' => 'enum', 'valores' => ['recibido', 'en_revision', 'reparado', 'entregado', 'sin_solucion']],
        ];
    }

    // Endpoint adicional: resumen por estado (usa el procedimiento almacenado sp_resumen_fichas_por_estado).
    public function resumen(array $p = []): void
    {
        \Core\Response::ok(200, 'Resumen de fichas por estado obtenido correctamente', $this->modelo->resumenPorEstado());
    }
}
