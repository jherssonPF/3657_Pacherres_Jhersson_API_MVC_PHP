<?php
// Controlador base: recibe la solicitud, valida, llama al modelo y arma la respuesta HTTP.
// Cada controlador concreto aporta su modelo, sus textos y su esquema de validacion.
namespace App\Controllers;

use Core\Request;
use Core\Response;
use Core\Validator;

abstract class BaseController
{
    protected string $singular;
    protected string $plural;
    protected object $modelo;
    protected array $esquema;

    // Punto de extension: un controlador puede transformar los datos antes de guardarlos.
    protected function preparar(array &$datos): void
    {
    }

    private function idValido(array $p): int
    {
        $id = Validator::id($p['id'] ?? null);
        if ($id === null) {
            Response::fallo(400, 'El identificador debe ser un numero entero positivo');
        }
        return $id;
    }

    private function noExiste(int $id): never
    {
        Response::fallo(404, "No existe {$this->singular} con id $id");
    }

    public function listar(array $p = []): void
    {
        Response::ok(200, "Lista de {$this->plural} obtenida correctamente", $this->modelo->listar());
    }

    public function obtener(array $p): void
    {
        $id = $this->idValido($p);
        $registro = $this->modelo->obtener($id);
        if (!$registro) {
            $this->noExiste($id);
        }
        Response::ok(200, "{$this->singular} encontrado", $registro);
    }

    public function crear(array $p = []): void
    {
        [$errores, $datos] = Validator::esquema(Request::cuerpo(), $this->esquema, false);
        if ($errores) {
            Response::fallo(400, 'Datos invalidos', $errores);
        }
        $this->preparar($datos);
        $id = $this->modelo->crear($datos);
        Response::ok(201, "{$this->singular} creado correctamente", $this->modelo->obtener($id));
    }

    // PUT exige todos los campos obligatorios; PATCH acepta solo los campos que se quieren cambiar.
    public function actualizar(array $p): void
    {
        $id = $this->idValido($p);
        $parcial = Request::metodo() === 'PATCH';
        [$errores, $datos] = Validator::esquema(Request::cuerpo(), $this->esquema, $parcial);
        if ($errores) {
            Response::fallo(400, 'Datos invalidos', $errores);
        }
        if (!$datos) {
            Response::fallo(400, 'No se enviaron campos validos para actualizar');
        }
        if (!$this->modelo->obtener($id)) {
            $this->noExiste($id);
        }
        $this->preparar($datos);
        $this->modelo->actualizar($id, $datos);
        Response::ok(200, "{$this->singular} actualizado correctamente", $this->modelo->obtener($id));
    }

    public function eliminar(array $p): void
    {
        $id = $this->idValido($p);
        if ($this->modelo->eliminar($id) === 0) {
            $this->noExiste($id);
        }
        Response::ok(200, "{$this->singular} eliminado correctamente");
    }
}
