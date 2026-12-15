<?php
namespace App\Models;

class FichaModel extends BaseModel
{
    protected string $tabla = 'ficha_diagnostico';
    protected string $pk = 'id_ficha';
    protected array $columnas = ['id_cliente', 'id_servicio', 'id_usuario', 'equipo', 'problema_reportado', 'revision_realizada', 'costo', 'estado'];
    protected array $seleccion = ['id_ficha', 'id_cliente', 'id_servicio', 'id_usuario', 'equipo', 'problema_reportado', 'revision_realizada', 'costo', 'fecha_ingreso', 'estado'];

    // Usa el procedimiento almacenado de la PA3: fichas agrupadas por estado.
    public function resumenPorEstado(): array
    {
        $stmt = $this->pdo()->query('CALL sp_resumen_fichas_por_estado()');
        $filas = $stmt->fetchAll();
        $stmt->closeCursor();
        return $filas;
    }
}
