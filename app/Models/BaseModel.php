<?php
// Modelo base: concentra las consultas SQL (PDO) de un CRUD para una tabla.
// Cada modelo concreto indica su tabla, su clave primaria y sus columnas.
namespace App\Models;

use Config\Database;
use PDO;

abstract class BaseModel
{
    protected string $tabla;
    protected string $pk;
    protected array $columnas;   // columnas que se pueden insertar o actualizar
    protected array $seleccion;  // columnas que se devuelven (la clave del usuario no se incluye)

    protected function pdo(): PDO
    {
        return Database::conectar();
    }

    private function campos(): string
    {
        return implode(', ', array_map(fn ($c) => "`$c`", $this->seleccion));
    }

    public function listar(): array
    {
        $sql = "SELECT {$this->campos()} FROM `{$this->tabla}` ORDER BY `{$this->pk}` ASC";
        return $this->pdo()->query($sql)->fetchAll();
    }

    public function obtener(int $id): ?array
    {
        $stmt = $this->pdo()->prepare("SELECT {$this->campos()} FROM `{$this->tabla}` WHERE `{$this->pk}` = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function crear(array $datos): int
    {
        $campos = array_values(array_intersect($this->columnas, array_keys($datos)));
        $lista = implode(', ', array_map(fn ($c) => "`$c`", $campos));
        $marcas = implode(', ', array_map(fn ($c) => ":$c", $campos));
        $stmt = $this->pdo()->prepare("INSERT INTO `{$this->tabla}` ($lista) VALUES ($marcas)");
        $stmt->execute(array_intersect_key($datos, array_flip($campos)));
        return (int) $this->pdo()->lastInsertId();
    }

    public function actualizar(int $id, array $datos): void
    {
        $campos = array_values(array_intersect($this->columnas, array_keys($datos)));
        $asignar = implode(', ', array_map(fn ($c) => "`$c` = :$c", $campos));
        $stmt = $this->pdo()->prepare("UPDATE `{$this->tabla}` SET $asignar WHERE `{$this->pk}` = :_id");
        $stmt->execute(array_intersect_key($datos, array_flip($campos)) + ['_id' => $id]);
    }

    public function eliminar(int $id): int
    {
        $stmt = $this->pdo()->prepare("DELETE FROM `{$this->tabla}` WHERE `{$this->pk}` = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount();
    }
}
