# API Portafolio de servicio tecnico (PHP + MVC)

API REST en PHP con arquitectura MVC y MySQL. Programacion Web Basica, ISIL 2026-20.

## Estructura
- `public/index.php`: front controller (toda solicitud entra por aqui)
- `routes/api.php`: endpoints
- `core/`: Router, Request, Response, Cors, Validator, Env
- `app/Controllers/`: validacion, llamada al modelo y respuesta
- `app/Models/`: consultas SQL con PDO
- `config/database.php`: conexion PDO (datos en `.env`)
- `database/PA4_Web_Portafolio.sql`: script de la base de datos con datos de prueba

## Ejecucion con XAMPP
1. Copiar la carpeta del proyecto en `C:\xampp\htdocs\`.
2. Iniciar **Apache** y **MySQL** desde el panel de XAMPP.
3. En phpMyAdmin, importar `database/PA4_Web_Portafolio.sql`.
4. Copiar `.env.example` como `.env` (en XAMPP el usuario es `root` y la clave esta vacia).
5. Probar en el navegador: `http://localhost/3657_Pacherres_Jhersson_API_MVC_PHP/public/api/estado`

## Endpoints
Modulos: `usuarios`, `categorias`, `servicios`, `clientes`, `mensajes`, `fichas`.

| Metodo | Ruta | Descripcion |
|---|---|---|
| GET | /api/{modulo} | Lista los registros |
| GET | /api/{modulo}/{id} | Consulta por id |
| POST | /api/{modulo} | Crea un registro |
| PUT / PATCH | /api/{modulo}/{id} | Actualiza (PUT completo, PATCH parcial) |
| DELETE | /api/{modulo}/{id} | Elimina |
| GET | /api/fichas/resumen | Resumen por estado (procedimiento almacenado) |

Codigos: 200, 201, 400 (datos invalidos), 404 (no existe), 409 (duplicado o relacionado), 500.

## Pruebas
Importar `postman/API_Portafolio_PHP.postman_collection.json` en Postman. La variable `baseUrl` apunta a `http://localhost/3657_Pacherres_Jhersson_API_MVC_PHP/public`.
