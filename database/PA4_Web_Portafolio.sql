/* ============================================================================
   PROGRAMACION WEB BASICA - PROCESO DE APRENDIZAJE 4 (script base de la PA3 usado por la API MVC)
   Estudiante : Jhersson Josue Pacherres Flores
   Motor      : MySQL 8
   Proyecto   : Portafolio personal de servicio tecnico y desarrollo web (PA2)
   Proyecto   : Parte administrativa del portafolio de servicio tecnico.

   Esta base de datos complementa el portafolio realizado en la PA2.
   ============================================================================ */

DROP DATABASE IF EXISTS portafolio_pa3;
CREATE DATABASE portafolio_pa3 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portafolio_pa3;

/* ---------------------------------------------------------------------------
   TABLAS
   --------------------------------------------------------------------------- */

-- 1) Usuarios del panel administrativo
CREATE TABLE usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre     VARCHAR(80)  NOT NULL,
    correo     VARCHAR(100) NOT NULL UNIQUE,
    clave      VARCHAR(255) NOT NULL,
    rol        ENUM('administrador', 'tecnico', 'asistente') NOT NULL DEFAULT 'asistente',
    estado     TINYINT(1)   NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- 2) Categorias de los servicios
CREATE TABLE categoria_servicio (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre       VARCHAR(50)  NOT NULL UNIQUE,
    descripcion  VARCHAR(150) NULL
) ENGINE=InnoDB;

-- 3) Servicios e ideas de proyecto que se muestran en el portafolio
CREATE TABLE servicio (
    id_servicio        INT AUTO_INCREMENT PRIMARY KEY,
    id_categoria       INT          NOT NULL,
    nombre             VARCHAR(100) NOT NULL,
    descripcion        VARCHAR(200) NOT NULL,
    tipo               ENUM('servicio', 'idea') NOT NULL DEFAULT 'servicio',
    precio_referencial DECIMAL(8,2) NULL,
    visible            TINYINT(1)   NOT NULL DEFAULT 1,
    CONSTRAINT fk_servicio_categoria FOREIGN KEY (id_categoria)
        REFERENCES categoria_servicio (id_categoria),
    CONSTRAINT ck_servicio_precio CHECK (precio_referencial IS NULL OR precio_referencial >= 0)
) ENGINE=InnoDB;

-- 4) Clientes: personas o pequenos negocios que piden un servicio
CREATE TABLE cliente (
    id_cliente     INT AUTO_INCREMENT PRIMARY KEY,
    nombre         VARCHAR(100) NOT NULL,
    tipo           ENUM('persona', 'negocio') NOT NULL DEFAULT 'persona',
    correo         VARCHAR(100) NOT NULL UNIQUE,
    telefono       VARCHAR(15)  NOT NULL,
    direccion      VARCHAR(120) NOT NULL,
    fecha_registro DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 5) Mensajes recibidos desde la seccion de contacto
CREATE TABLE mensaje_contacto (
    id_mensaje       INT AUTO_INCREMENT PRIMARY KEY,
    id_servicio      INT          NULL,
    id_usuario       INT          NULL,
    nombre_remitente VARCHAR(100) NOT NULL,
    correo_remitente VARCHAR(100) NOT NULL,
    asunto           VARCHAR(100) NOT NULL,
    mensaje          VARCHAR(300) NOT NULL,
    fecha_envio      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado           ENUM('nuevo', 'leido', 'respondido') NOT NULL DEFAULT 'nuevo',
    CONSTRAINT fk_mensaje_servicio FOREIGN KEY (id_servicio)
        REFERENCES servicio (id_servicio) ON DELETE SET NULL,
    CONSTRAINT fk_mensaje_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuario (id_usuario) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 6) Fichas de diagnostico de los equipos que se reciben
CREATE TABLE ficha_diagnostico (
    id_ficha           INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente         INT          NOT NULL,
    id_servicio        INT          NOT NULL,
    id_usuario         INT          NOT NULL,
    equipo             VARCHAR(80)  NOT NULL,
    problema_reportado VARCHAR(200) NOT NULL,
    revision_realizada VARCHAR(200) NULL,
    costo              DECIMAL(8,2) NOT NULL DEFAULT 0,
    fecha_ingreso      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado             ENUM('recibido', 'en_revision', 'reparado', 'entregado', 'sin_solucion')
                       NOT NULL DEFAULT 'recibido',
    CONSTRAINT fk_ficha_cliente  FOREIGN KEY (id_cliente)  REFERENCES cliente (id_cliente),
    CONSTRAINT fk_ficha_servicio FOREIGN KEY (id_servicio) REFERENCES servicio (id_servicio),
    CONSTRAINT fk_ficha_usuario  FOREIGN KEY (id_usuario)  REFERENCES usuario (id_usuario),
    CONSTRAINT ck_ficha_costo CHECK (costo >= 0)
) ENGINE=InnoDB;

/* ---------------------------------------------------------------------------
   INDICES (para las busquedas mas comunes del panel administrativo)
   --------------------------------------------------------------------------- */
CREATE INDEX idx_servicio_tipo     ON servicio (tipo);
CREATE INDEX idx_cliente_nombre    ON cliente (nombre);
CREATE INDEX idx_mensaje_estado    ON mensaje_contacto (estado);
CREATE INDEX idx_ficha_estado      ON ficha_diagnostico (estado);
CREATE INDEX idx_ficha_fecha       ON ficha_diagnostico (fecha_ingreso);

/* ---------------------------------------------------------------------------
   DATOS DE PRUEBA (maximo 10 registros por tabla)
   --------------------------------------------------------------------------- */

INSERT INTO usuario (nombre, correo, clave, rol, estado) VALUES
('Jhersson Pacherres', 'admin@portafolio.com',   SHA2('Admin2026', 256),   'administrador', 1),
('Tecnico Colaborador', 'tecnico@portafolio.com', SHA2('Tecnico2026', 256), 'tecnico',       1),
('Asistente de Soporte', 'asistente@portafolio.com', SHA2('Asist2026', 256), 'asistente',    1);

INSERT INTO categoria_servicio (nombre, descripcion) VALUES
('Soporte tecnico',          'Ayuda con problemas basicos de computadoras'),
('Mantenimiento',            'Revision y cuidado preventivo de equipos'),
('Desarrollo web',           'Paginas web sencillas para negocios y personas'),
('Herramientas de gestion',  'Fichas y formularios para llevar control del trabajo');

INSERT INTO servicio (id_categoria, nombre, descripcion, tipo, precio_referencial, visible) VALUES
(1, 'Soporte tecnico basico',               'Ayuda con problemas basicos de computadoras',                   'servicio', 30.00, 1),
(1, 'Instalacion de programas',             'Instalacion de programas y antivirus',                          'servicio', 25.00, 1),
(1, 'Configuracion de computadoras',        'Configuracion inicial de equipos nuevos',                       'servicio', 40.00, 1),
(2, 'Mantenimiento preventivo de PC',       'Revision general y limpieza de la computadora',                 'servicio', 50.00, 1),
(2, 'Limpieza interna y pasta termica',     'Limpieza interna y cambio de pasta termica del procesador',     'servicio', 60.00, 1),
(3, 'Pagina para servicio tecnico',         'Idea de pagina web para mostrar servicios y formas de contacto', 'idea',     NULL,  1),
(4, 'Ficha de diagnostico digital',         'Ficha para anotar el problema de una computadora y su revision', 'idea',     NULL,  1),
(2, 'Recomendaciones de cuidado de PC',     'Consejos para cuidar y alargar la vida de una computadora',     'servicio',  0.00, 1);

INSERT INTO cliente (nombre, tipo, correo, telefono, direccion, fecha_registro) VALUES
('Carlos Ramirez',          'persona', 'carlos.ramirez@mail.com',   '987654321', 'Av. Arequipa 1234, Lince',        '2026-09-05 10:20:00'),
('Maria Torres',            'persona', 'maria.torres@mail.com',     '976543210', 'Jr. Union 456, Lima',             '2026-09-08 11:00:00'),
('Bodega Don Lucho',        'negocio', 'bodega.lucho@mail.com',     '965432109', 'Calle Los Pinos 789, Miraflores', '2026-09-10 09:30:00'),
('Ana Flores',              'persona', 'ana.flores@mail.com',       '954321098', 'Av. Brasil 321, Jesus Maria',     '2026-09-15 16:45:00'),
('Libreria El Estudiante',  'negocio', 'libreria.estudiante@mail.com','943210987','Av. La Marina 1500, San Miguel', '2026-09-20 12:20:00'),
('Jorge Castillo',          'persona', 'jorge.castillo@mail.com',   '932109876', 'Jr. Cusco 654, Brena',            '2026-09-24 08:50:00'),
('Cabinas Net Express',     'negocio', 'cabinas.netexpress@mail.com','921098765','Av. Javier Prado 2020, San Isidro','2026-09-30 14:10:00'),
('Carmen Vargas',           'persona', 'carmen.vargas@mail.com',    '910987654', 'Calle Las Flores 147, Surco',     '2026-10-05 17:30:00'),
('Panaderia La Esquina',    'negocio', 'panaderia.esquina@mail.com','999888777', 'Av. Benavides 980, Surco',        '2026-10-12 10:40:00'),
('Miguel Rojas',            'persona', 'miguel.rojas@mail.com',     '988777666', 'Jr. Huancavelica 258, Lima',      '2026-10-18 13:00:00');

INSERT INTO mensaje_contacto (id_servicio, id_usuario, nombre_remitente, correo_remitente, asunto, mensaje, fecha_envio, estado) VALUES
(1,    1,    'Carlos Ramirez',         'carlos.ramirez@mail.com',      'Consulta por soporte',       'Mi laptop esta muy lenta, pueden revisarla?',                     '2026-09-05 10:20:00', 'respondido'),
(4,    1,    'Bodega Don Lucho',       'bodega.lucho@mail.com',        'Mantenimiento de equipos',   'Necesito mantenimiento para 3 computadoras del negocio.',         '2026-09-10 09:30:00', 'respondido'),
(6,    NULL, 'Libreria El Estudiante', 'libreria.estudiante@mail.com', 'Pagina web',                 'Quisiera una pagina simple para mostrar mis productos.',          '2026-09-20 12:20:00', 'leido'),
(2,    2,    'Ana Flores',             'ana.flores@mail.com',          'Instalacion de programas',   'Necesito instalar Office y un antivirus.',                        '2026-09-15 16:45:00', 'respondido'),
(3,    NULL, 'Jorge Castillo',         'jorge.castillo@mail.com',      'Configuracion de PC nueva',  'Compre una PC armada y necesito configurarla.',                   '2026-09-24 08:50:00', 'nuevo'),
(7,    NULL, 'Cabinas Net Express',    'cabinas.netexpress@mail.com',  'Ficha de diagnostico',       'Me interesa llevar un control de las reparaciones.',              '2026-09-30 14:10:00', 'nuevo'),
(5,    3,    'Carmen Vargas',          'carmen.vargas@mail.com',       'Limpieza interna',           'Mi computadora se calienta mucho.',                               '2026-10-05 17:30:00', 'leido'),
(NULL, NULL, 'Miguel Rojas',           'miguel.rojas@mail.com',        'Consulta general',           'Quisiera saber en que zonas atienden.',                           '2026-10-18 13:00:00', 'nuevo');

INSERT INTO ficha_diagnostico (id_cliente, id_servicio, id_usuario, equipo, problema_reportado, revision_realizada, costo, fecha_ingreso, estado) VALUES
(1,  1, 1, 'Laptop HP 15',            'Funciona muy lento',           'Se reviso el disco y se elimino software innecesario',   30.00, '2026-09-06 09:00:00', 'entregado'),
(3,  4, 2, 'PC de escritorio Dell',   'Se apaga sola',                'Limpieza de polvo y revision del ventilador',            50.00, '2026-09-12 11:30:00', 'entregado'),
(3,  4, 2, 'PC de escritorio Lenovo', 'No enciende',                  'Fuente de poder danada, se recomienda reemplazo',        80.00, '2026-09-12 11:45:00', 'reparado'),
(4,  2, 1, 'Laptop Asus VivoBook',    'Necesita programas basicos',   'Instalacion de Office y antivirus',                      25.00, '2026-09-18 15:10:00', 'entregado'),
(6,  3, 3, 'PC armada',               'Configuracion inicial',        'Instalacion de Windows y controladores',                 40.00, '2026-09-25 10:00:00', 'entregado'),
(7,  5, 2, 'PC de cabina 1',          'Sobrecalentamiento',           'Limpieza interna y cambio de pasta termica',             60.00, '2026-10-03 16:20:00', 'entregado'),
(7,  5, 2, 'PC de cabina 2',          'Sobrecalentamiento',           'Limpieza interna',                                       60.00, '2026-10-03 16:40:00', 'reparado'),
(8,  5, 3, 'Laptop Acer Aspire',      'Se calienta mucho',            'En revision del ventilador',                              0.00, '2026-10-20 12:00:00', 'en_revision'),
(5,  1, 1, 'Computadora de caja',     'No reconoce la impresora',     NULL,                                                      0.00, '2026-10-28 09:30:00', 'recibido'),
(10, 3, 3, 'Laptop Toshiba',          'Pantalla con fallas',          'Panel danado: no conviene reparar',                      15.00, '2026-10-29 14:00:00', 'sin_solucion');

/* ---------------------------------------------------------------------------
   PROCEDIMIENTOS ALMACENADOS
   --------------------------------------------------------------------------- */
DELIMITER $$

-- SP 1: registra una ficha y devuelve su codigo.
CREATE PROCEDURE sp_registrar_ficha (
    IN  p_id_cliente  INT,
    IN  p_id_servicio INT,
    IN  p_id_usuario  INT,
    IN  p_equipo      VARCHAR(80),
    IN  p_problema    VARCHAR(200),
    OUT p_id_ficha    INT
)
BEGIN
    SET p_id_ficha = NULL;

    IF NOT EXISTS (SELECT 1 FROM cliente WHERE id_cliente = p_id_cliente) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El cliente no existe';
    ELSEIF NOT EXISTS (SELECT 1 FROM servicio WHERE id_servicio = p_id_servicio) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El servicio no existe';
    ELSEIF NOT EXISTS (SELECT 1 FROM usuario WHERE id_usuario = p_id_usuario AND estado = 1) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El usuario no existe o esta inactivo';
    ELSE
        INSERT INTO ficha_diagnostico (id_cliente, id_servicio, id_usuario, equipo, problema_reportado)
        VALUES (p_id_cliente, p_id_servicio, p_id_usuario, p_equipo, p_problema);

        SET p_id_ficha = LAST_INSERT_ID();
    END IF;
END$$

-- SP 2: actualiza el estado y los datos de revision de una ficha.
CREATE PROCEDURE sp_actualizar_estado_ficha (
    IN p_id_ficha INT,
    IN p_estado   VARCHAR(20),
    IN p_revision VARCHAR(200),
    IN p_costo    DECIMAL(8,2)
)
BEGIN
    IF p_estado IS NULL OR p_estado NOT IN ('recibido', 'en_revision', 'reparado', 'entregado', 'sin_solucion') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Estado no valido';
    ELSEIF NOT EXISTS (SELECT 1 FROM ficha_diagnostico WHERE id_ficha = p_id_ficha) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La ficha no existe';
    ELSEIF p_costo IS NOT NULL AND p_costo < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El costo no puede ser negativo';
    ELSE
        UPDATE ficha_diagnostico
        SET estado             = p_estado,
            revision_realizada = COALESCE(p_revision, revision_realizada),
            costo              = COALESCE(p_costo, costo)
        WHERE id_ficha = p_id_ficha;
    END IF;
END$$

-- SP 3: muestra las fichas agrupadas por estado.
CREATE PROCEDURE sp_resumen_fichas_por_estado ()
BEGIN
    SELECT estado,
           COUNT(*)   AS total_fichas,
           SUM(costo) AS total_costo
    FROM ficha_diagnostico
    GROUP BY estado
    ORDER BY total_fichas DESC;
END$$

DELIMITER ;

/* ---------------------------------------------------------------------------
   EJEMPLOS PARA PROBAR LOS PROCEDIMIENTOS
   Se dejan comentados para mantener los 10 registros de prueba.
   --------------------------------------------------------------------------- */
-- CALL sp_registrar_ficha(2, 1, 1, 'Laptop Dell Inspiron', 'No conecta al WiFi', @nueva_ficha);
-- SELECT @nueva_ficha AS id_ficha_registrada;
-- CALL sp_actualizar_estado_ficha(9, 'en_revision', 'Se esta probando el cable y los controladores', NULL);
-- CALL sp_resumen_fichas_por_estado();
