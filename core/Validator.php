<?php
// Validaciones de los datos de entrada. Cada controlador define su "esquema" y se valida con esquema().
namespace Core;

class Validator
{
    // Devuelve el id como entero, o null si no es un entero positivo.
    public static function id(mixed $valor): ?int
    {
        return preg_match('/^[1-9]\d*$/', (string) $valor) ? (int) $valor : null;
    }

    // $parcial = true (PATCH): solo se validan los campos enviados. false (POST/PUT): se exigen los obligatorios.
    public static function esquema(array $cuerpo, array $esquema, bool $parcial): array
    {
        $errores = [];
        $datos = [];

        foreach ($esquema as $campo => $regla) {
            if (!array_key_exists($campo, $cuerpo)) {
                if (!empty($regla['requerido']) && !$parcial) {
                    $errores[] = "El campo '$campo' es obligatorio";
                }
                continue;
            }
            [$valor, $error] = self::campo($campo, $cuerpo[$campo], $regla);
            if ($error !== null) {
                $errores[] = $error;
            } else {
                $datos[$campo] = $valor;
            }
        }
        return [$errores, $datos];
    }

    // Largo en caracteres (funciona aunque la extension mbstring no este activa).
    private static function largo(string $texto): int
    {
        return function_exists('mb_strlen') ? mb_strlen($texto) : (int) preg_match_all('/./su', $texto);
    }

    // Valida un campo segun su regla. Devuelve [valor, error].
    private static function campo(string $campo, mixed $valor, array $regla): array
    {
        if ($valor === null) {
            return !empty($regla['nulable']) ? [null, null] : [null, "El campo '$campo' no puede ser nulo"];
        }

        switch ($regla['tipo']) {
            case 'string':
            case 'email':
            case 'telefono':
                if (!is_string($valor)) {
                    return [null, "El campo '$campo' debe ser texto"];
                }
                $texto = trim($valor);
                if ($texto === '') {
                    return !empty($regla['nulable']) ? [null, null] : [null, "El campo '$campo' no puede estar vacio"];
                }
                $largo = self::largo($texto);
                if (isset($regla['min']) && $largo < $regla['min']) {
                    return [null, "El campo '$campo' debe tener al menos {$regla['min']} caracteres"];
                }
                if (isset($regla['max']) && $largo > $regla['max']) {
                    return [null, "El campo '$campo' no puede superar {$regla['max']} caracteres"];
                }
                if ($regla['tipo'] === 'email' && !preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $texto)) {
                    return [null, "El campo '$campo' no tiene formato de correo valido"];
                }
                if ($regla['tipo'] === 'telefono' && !preg_match('/^[0-9+\-\s]{6,15}$/', $texto)) {
                    return [null, "El campo '$campo' debe tener entre 6 y 15 digitos"];
                }
                return [$texto, null];

            case 'int':
                if (is_bool($valor) || !is_numeric($valor) || (float) $valor != (int) $valor || (int) $valor < 1) {
                    return [null, "El campo '$campo' debe ser un numero entero positivo"];
                }
                return [(int) $valor, null];

            case 'decimal':
                if (is_bool($valor) || !is_numeric($valor)) {
                    return [null, "El campo '$campo' debe ser un numero"];
                }
                $numero = (float) $valor;
                if ($numero < 0) {
                    return [null, "El campo '$campo' no puede ser negativo"];
                }
                if ($numero > 999999.99) {
                    return [null, "El campo '$campo' supera el maximo permitido (999999.99)"];
                }
                return [round($numero, 2), null];

            case 'enum':
                return in_array($valor, $regla['valores'], true)
                    ? [$valor, null]
                    : [null, "El campo '$campo' debe ser uno de: " . implode(', ', $regla['valores'])];

            case 'bool01':
                if ($valor === true || $valor === 1) {
                    return [1, null];
                }
                if ($valor === false || $valor === 0) {
                    return [0, null];
                }
                return [null, "El campo '$campo' debe ser 0 o 1"];
        }
        return [null, "Tipo de validacion desconocido para '$campo'"];
    }
}
