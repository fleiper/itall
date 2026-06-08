-- ============================================================
--  Script SQL — Sistema de Cadastro e Login
--  Banco: MySQL 8+ / MariaDB 10.6+
-- ============================================================

CREATE DATABASE IF NOT EXISTS auth_system
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE auth_system;

-- ------------------------------------------------------------
--  Tabela: users
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome        VARCHAR(255)    NOT NULL,
    email       VARCHAR(255)    NOT NULL,
    senha_hash  VARCHAR(255)    NOT NULL,            -- bcrypt
    remember_token VARCHAR(100) NULL,
    created_at  TIMESTAMP       NULL DEFAULT NULL,
    updated_at  TIMESTAMP       NULL DEFAULT NULL,

    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)               -- garante unicidade
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  (Opcional) Usuário de teste — senha: 123456
--  Hash gerado com bcrypt (rounds=12)
-- ------------------------------------------------------------
INSERT INTO users (nome, email, senha_hash, created_at, updated_at) VALUES
(
    'Admin Teste',
    'admin@exemplo.com',
    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    NOW(),
    NOW()
);
