<?php
// Router sencillo: asocia metodo + ruta (con parametros como {id}) a un controlador.
namespace Core;

class Router
{
    private array $rutas = [];

    public function agregar(string $metodo, string $patron, array $accion): void
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $patron) . '$#';
        $this->rutas[] = [$metodo, $regex, $accion];
    }

    public function get(string $p, array $a): void    { $this->agregar('GET', $p, $a); }
    public function post(string $p, array $a): void   { $this->agregar('POST', $p, $a); }
    public function put(string $p, array $a): void    { $this->agregar('PUT', $p, $a); }
    public function patch(string $p, array $a): void  { $this->agregar('PATCH', $p, $a); }
    public function delete(string $p, array $a): void { $this->agregar('DELETE', $p, $a); }

    public function despachar(string $metodo, string $ruta): void
    {
        foreach ($this->rutas as [$m, $regex, [$clase, $funcion]]) {
            if ($m === $metodo && preg_match($regex, $ruta, $coincidencias)) {
                $parametros = array_filter($coincidencias, 'is_string', ARRAY_FILTER_USE_KEY);
                (new $clase())->$funcion($parametros);
                return;
            }
        }
        Response::fallo(404, "La ruta $metodo $ruta no existe");
    }
}
