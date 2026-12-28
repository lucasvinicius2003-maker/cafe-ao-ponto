-- ============================================================================
-- Banco de dados do Café ao Ponto (projeto demonstrativo de portfólio)
-- Pode ser executado mais de uma vez: usa "IF NOT EXISTS" e NÃO apaga dados.
-- Como importar no XAMPP: phpMyAdmin > Importar, ou pelo terminal:
--     mysql -u root -p < configuracao/banco_de_dados.sql
-- Depois crie o usuário da aplicação (configuracao/usuario_mysql.sql) e o primeiro
-- administrador pelo terminal (php ferramentas/criar_primeiro_admin.php).
-- ============================================================================

CREATE DATABASE IF NOT EXISTS cafe_ao_ponto
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE cafe_ao_ponto;

-- Administradores do painel. NÃO existe cadastro público: contas são criadas
-- somente pelo script de linha de comando (ferramentas/criar_primeiro_admin.php).
CREATE TABLE IF NOT EXISTS usuarios (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome           VARCHAR(100)  NOT NULL,
    email          VARCHAR(150)  NOT NULL UNIQUE,
    senha_hash     VARCHAR(255)  NOT NULL,           -- somente o hash (password_hash); nunca a senha
    criado_em      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tokens do recurso "Lembrar-me neste dispositivo" (guardamos só o hash do validator).
CREATE TABLE IF NOT EXISTS lembrar_me_tokens (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id      INT UNSIGNED NOT NULL,
    selector        VARCHAR(64)  NOT NULL UNIQUE,
    validator_hash  VARCHAR(255) NOT NULL,
    expira_em       DATETIME     NOT NULL,
    criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Falhas de login, para bloquear temporariamente tentativas repetidas (força bruta).
-- Guarda apenas HMAC do e-mail e do IP (não o dado em texto puro); registros com mais
-- de 24 horas são apagados automaticamente pela aplicação.
CREATE TABLE IF NOT EXISTS tentativas_login (
    id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email_hash    CHAR(64)  NOT NULL,
    ip_hash       CHAR(64)  NOT NULL,
    tentativa_em  DATETIME  NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_tentativas_email (email_hash, tentativa_em),
    INDEX idx_tentativas_ip (ip_hash, tentativa_em)
) ENGINE=InnoDB;
