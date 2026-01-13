-- lisi3310.sql
-- Version 0.7
-- Base de datos para Monitor de Actividad de Protocolos de Red

USE lisi3310;

-- =========================
-- TABLA: fabricante
-- =========================
CREATE TABLE fabricante (
    id_fabricante INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

-- =========================
-- TABLA: equipo
-- =========================
CREATE TABLE equipo (
    id_equipo INT AUTO_INCREMENT PRIMARY KEY,
    hostname VARCHAR(100) NOT NULL,
    mac VARCHAR(50) NOT NULL UNIQUE,
    ip VARCHAR(50),
    sistema_operativo VARCHAR(150),
    id_fabricante INT,
    FOREIGN KEY (id_fabricante) REFERENCES fabricante(id_fabricante)
);

-- =========================
-- TABLA: protocolo
-- =========================
CREATE TABLE protocolo (
    id_protocolo INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(10) NOT NULL
);

-- =========================
-- TABLA: uso_puerto
-- =========================
CREATE TABLE uso_puerto (
    id_uso INT AUTO_INCREMENT PRIMARY KEY,
    id_equipo INT NOT NULL,
    id_protocolo INT NOT NULL,
    puerto INT NOT NULL,
    fecha DATETIME NOT NULL,
    FOREIGN KEY (id_equipo) REFERENCES equipo(id_equipo),
    FOREIGN KEY (id_protocolo) REFERENCES protocolo(id_protocolo)
);

-- Protocolos base
INSERT INTO protocolo (nombre) VALUES ('TCP'), ('UDP');
