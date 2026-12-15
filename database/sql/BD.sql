-- Seguimiento de egresados del ITSCC

CREATE DATABASE IF NOT EXISTS seguimiento_egresados
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE seguimiento_egresados;

-- ACCESO Y CATÁLOGOS

CREATE TABLE roles (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  clave VARCHAR(30) NOT NULL,
  nombre VARCHAR(50) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_roles_clave (clave)
) ENGINE=InnoDB;

CREATE TABLE carreras (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  clave VARCHAR(20) NULL,
  nombre VARCHAR(120) NOT NULL,
  plan_estudios VARCHAR(20) NULL,
  nivel VARCHAR(20) NOT NULL DEFAULT 'Licenciatura',
  PRIMARY KEY (id),
  UNIQUE KEY uq_carreras_clave (clave)
) ENGINE=InnoDB;

CREATE TABLE usuarios (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  rol_id INT UNSIGNED NOT NULL,
  carrera_id INT UNSIGNED NULL COMMENT 'Obligatoria para jefes de carrera; NULL para administradores',
  nombre VARCHAR(150) NOT NULL,
  correo VARCHAR(120) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_correo (correo),
  KEY idx_usuarios_rol (rol_id),
  KEY idx_usuarios_carrera (carrera_id),
  CONSTRAINT fk_usuarios_rol FOREIGN KEY (rol_id) REFERENCES roles (id),
  CONSTRAINT fk_usuarios_carrera FOREIGN KEY (carrera_id) REFERENCES carreras (id)
) ENGINE=InnoDB;

CREATE TABLE codigo_verificacion (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NULL,
  correo VARCHAR(120) NOT NULL,
  codigo VARCHAR(255) NOT NULL,
  expira_en DATETIME NOT NULL,
  usado TINYINT(1) NOT NULL DEFAULT 0,
  creado_en TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_codigo_verificacion_correo (correo),
  KEY idx_codigo_verificacion_usuario (usuario_id),
  CONSTRAINT fk_codigo_verificacion_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE areas_aplicacion (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  carrera_id INT UNSIGNED NOT NULL,
  nombre VARCHAR(120) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_areas_carrera_nombre (carrera_id, nombre),
  CONSTRAINT fk_areas_carrera FOREIGN KEY (carrera_id) REFERENCES carreras (id)
) ENGINE=InnoDB;

-- EGRESADOS Y EMPRESAS

CREATE TABLE egresados (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  carrera_id INT UNSIGNED NOT NULL,
  registrado_por INT UNSIGNED NULL COMMENT 'Usuario que lo dio de alta',
  no_control VARCHAR(20) NOT NULL,
  nombre VARCHAR(150) NOT NULL,
  fecha_nacimiento DATE NULL,
  curp CHAR(18) NULL,
  sexo VARCHAR(15) NULL,
  estado_civil VARCHAR(20) NULL,
  domicilio VARCHAR(200) NULL,
  ciudad VARCHAR(80) NULL,
  municipio VARCHAR(80) NULL,
  estado VARCHAR(80) NULL,
  telefono VARCHAR(20) NULL,
  especialidad VARCHAR(100) NULL,
  fecha_egreso DATE NULL,
  titulado TINYINT(1) NULL,
  dominio_ingles TINYINT UNSIGNED NULL,
  dominio_otro_idioma TINYINT UNSIGNED NULL,
  manejo_paqueteria TINYINT UNSIGNED NULL,
  verificado TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_egresados_no_control (no_control),
  UNIQUE KEY uq_egresados_curp (curp),
  KEY idx_egresados_carrera (carrera_id),
  KEY idx_egresados_registrado_por (registrado_por),
  CONSTRAINT fk_egresados_carrera FOREIGN KEY (carrera_id) REFERENCES carreras (id),
  CONSTRAINT fk_egresados_registrado_por FOREIGN KEY (registrado_por) REFERENCES usuarios (id),
  CONSTRAINT ck_egresados_ingles CHECK (dominio_ingles IS NULL OR dominio_ingles BETWEEN 0 AND 100),
  CONSTRAINT ck_egresados_otro_idioma CHECK (dominio_otro_idioma IS NULL OR dominio_otro_idioma BETWEEN 0 AND 100),
  CONSTRAINT ck_egresados_paqueteria CHECK (manejo_paqueteria IS NULL OR manejo_paqueteria BETWEEN 0 AND 100)
) ENGINE=InnoDB;

CREATE TABLE seguimiento_etapa1 (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  carrera_id INT UNSIGNED NOT NULL,
  capturado_por INT UNSIGNED NOT NULL,
  anio SMALLINT UNSIGNED NOT NULL,
  plan VARCHAR(10) NOT NULL,
  nivel VARCHAR(20) NOT NULL DEFAULT 'Licenciatura',
  sector_educativo INT UNSIGNED NOT NULL DEFAULT 0,
  sector_primario INT UNSIGNED NOT NULL DEFAULT 0,
  sector_secundario INT UNSIGNED NOT NULL DEFAULT 0,
  sector_terciario INT UNSIGNED NOT NULL DEFAULT 0,
  institucion_publica INT UNSIGNED NOT NULL DEFAULT 0,
  institucion_privada INT UNSIGNED NOT NULL DEFAULT 0,
  perfil_si INT UNSIGNED NOT NULL DEFAULT 0,
  perfil_no INT UNSIGNED NOT NULL DEFAULT 0,
  perfil_parcial INT UNSIGNED NOT NULL DEFAULT 0,
  estudiantes INT UNSIGNED NOT NULL DEFAULT 0,
  sin_empleo INT UNSIGNED NOT NULL DEFAULT 0,
  sin_ubicar INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_etapa1_carrera_plan_anio (carrera_id, plan, nivel, anio),
  KEY idx_etapa1_capturado_por (capturado_por),
  CONSTRAINT fk_etapa1_carrera FOREIGN KEY (carrera_id) REFERENCES carreras (id),
  CONSTRAINT fk_etapa1_capturista FOREIGN KEY (capturado_por) REFERENCES usuarios (id)
) ENGINE=InnoDB;

CREATE TABLE ubicaciones (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  egresado_id INT UNSIGNED NOT NULL,
  area_id INT UNSIGNED NULL,
  situacion ENUM('ubicado','estudiante','sin_empleo','no_ubicado') NOT NULL DEFAULT 'no_ubicado',
  sector ENUM('educativo','primario','secundario','terciario') NULL,
  tipo_institucion ENUM('publica','privada') NULL,
  relacion_perfil ENUM('si','no','parcial') NULL,
  empresa_cargo VARCHAR(200) NULL,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_ubicaciones_egresado (egresado_id),
  KEY idx_ubicaciones_area (area_id),
  CONSTRAINT fk_ubicaciones_egresado FOREIGN KEY (egresado_id) REFERENCES egresados (id),
  CONSTRAINT fk_ubicaciones_area FOREIGN KEY (area_id) REFERENCES areas_aplicacion (id)
) ENGINE=InnoDB;

CREATE TABLE empresas (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(150) NOT NULL,
  domicilio VARCHAR(200) NULL,
  ciudad VARCHAR(80) NULL,
  municipio VARCHAR(80) NULL,
  estado VARCHAR(80) NULL,
  telefono VARCHAR(20) NULL,
  correo VARCHAR(120) NULL,
  tipo VARCHAR(10) NULL,
  tamano VARCHAR(20) NULL,
  actividad_economica VARCHAR(100) NULL,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

-- ENCUESTAS (ETAPA 2)

CREATE TABLE encuestas (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  tipo ENUM('egresado','empresario') NOT NULL,
  nombre VARCHAR(120) NOT NULL,
  activa TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

CREATE TABLE apartados (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  encuesta_id INT UNSIGNED NOT NULL,
  codigo VARCHAR(10) NULL,
  nombre VARCHAR(150) NOT NULL,
  orden INT NULL,
  PRIMARY KEY (id),
  CONSTRAINT fk_apartados_encuesta FOREIGN KEY (encuesta_id) REFERENCES encuestas (id)
) ENGINE=InnoDB;

CREATE TABLE preguntas (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  apartado_id INT UNSIGNED NOT NULL,
  codigo VARCHAR(10) NULL,
  texto TEXT NOT NULL,
  tipo ENUM('unica','multiple','escala','numerica','texto') NOT NULL,
  orden INT NULL,
  PRIMARY KEY (id),
  CONSTRAINT fk_preguntas_apartado FOREIGN KEY (apartado_id) REFERENCES apartados (id)
) ENGINE=InnoDB;

CREATE TABLE opciones (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  pregunta_id INT UNSIGNED NOT NULL,
  texto VARCHAR(150) NOT NULL,
  orden INT NULL,
  PRIMARY KEY (id),
  CONSTRAINT fk_opciones_pregunta FOREIGN KEY (pregunta_id) REFERENCES preguntas (id)
) ENGINE=InnoDB;

CREATE TABLE encuestas_aplicadas (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  encuesta_id INT UNSIGNED NOT NULL,
  egresado_id INT UNSIGNED NULL,
  empresa_id INT UNSIGNED NULL,
  capturado_por INT UNSIGNED NOT NULL,
  fecha_aplicacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_aplicadas_egresado (egresado_id),
  CONSTRAINT fk_aplicadas_encuesta FOREIGN KEY (encuesta_id) REFERENCES encuestas (id),
  CONSTRAINT fk_aplicadas_egresado FOREIGN KEY (egresado_id) REFERENCES egresados (id),
  CONSTRAINT fk_aplicadas_empresa FOREIGN KEY (empresa_id) REFERENCES empresas (id),
  CONSTRAINT fk_aplicadas_capturista FOREIGN KEY (capturado_por) REFERENCES usuarios (id),
  CONSTRAINT ck_aplicadas_sujeto CHECK (
    (egresado_id IS NOT NULL AND empresa_id IS NULL)
    OR (egresado_id IS NULL AND empresa_id IS NOT NULL)
  )
) ENGINE=InnoDB;

CREATE TABLE respuestas (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  encuesta_aplicada_id INT UNSIGNED NOT NULL,
  pregunta_id INT UNSIGNED NOT NULL,
  opcion_id INT UNSIGNED NULL,
  valor_texto TEXT NULL,
  valor_numero DECIMAL(10,2) NULL,
  PRIMARY KEY (id),
  KEY idx_respuestas_pregunta_opcion (pregunta_id, opcion_id),
  CONSTRAINT fk_respuestas_aplicada FOREIGN KEY (encuesta_aplicada_id)
    REFERENCES encuestas_aplicadas (id) ON DELETE CASCADE,
  CONSTRAINT fk_respuestas_pregunta FOREIGN KEY (pregunta_id) REFERENCES preguntas (id),
  CONSTRAINT fk_respuestas_opcion FOREIGN KEY (opcion_id) REFERENCES opciones (id)
) ENGINE=InnoDB;

-- DATOS INICIALES

INSERT INTO roles (clave, nombre) VALUES
  ('administrador', 'Administrador'),
  ('jefe_carrera', 'Jefe de carrera'),
  ('usuario_estandar', 'Usuario estándar')
ON DUPLICATE KEY UPDATE
  nombre = VALUES(nombre);

INSERT INTO carreras (clave, nombre, plan_estudios, nivel) VALUES
  ('ARQU-2010-204', 'Arquitectura', '2010', 'Licenciatura'),
  ('GAST-2010-215', 'Gastronomía', '2010', 'Licenciatura'),
  ('IEME-2010-210', 'Ingeniería Electromecánica', '2010', 'Licenciatura'),
  ('IGEM-2009-201', 'Ingeniería en Gestión Empresarial', '2009', 'Licenciatura'),
  ('IIAL-2010-219', 'Ingeniería en Industrias Alimentarias', '2010', 'Licenciatura'),
  ('ISIC-2010-224', 'Ingeniería en Sistemas Computacionales', '2010', 'Licenciatura'),
  ('IIND-2010-227', 'Ingeniería Industrial', '2010', 'Licenciatura'),
  ('LADM-2010-234', 'Licenciatura en Administración', '2010', 'Licenciatura')
ON DUPLICATE KEY UPDATE
  nombre = VALUES(nombre),
  plan_estudios = VALUES(plan_estudios),
  nivel = VALUES(nivel);