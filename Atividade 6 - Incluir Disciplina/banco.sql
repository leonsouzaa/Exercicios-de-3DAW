CREATE DATABASE IF NOT EXISTS faculdade
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE faculdade;

CREATE TABLE IF NOT EXISTS disciplina (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    sigla         VARCHAR(10)  NOT NULL,
    nome          VARCHAR(100) NOT NULL,
    carga_horaria SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_disciplina_sigla (sigla)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
