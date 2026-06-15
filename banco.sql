-- ControleFit - Script de criação do banco de dados
-- SGBD: MySQL

CREATE DATABASE IF NOT EXISTS controlefit CHARACTER SET utf8 COLLATE utf8_general_ci;
USE controlefit;

-- 1. TABELA: usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario  INT AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,
    senha       VARCHAR(255) NOT NULL,
    nivel       VARCHAR(20)  NOT NULL DEFAULT 'recepcionista',
    data_cadastro TIMESTAMP  NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- 2. TABELA: planos
CREATE TABLE IF NOT EXISTS planos (
    id_plano      INT AUTO_INCREMENT PRIMARY KEY,
    nome_plano    VARCHAR(100) NOT NULL,
    descricao     TEXT,
    valor         DECIMAL(10,2) NOT NULL,
    duracao_meses INT NOT NULL,
    data_cadastro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- 3. TABELA: alunos
CREATE TABLE IF NOT EXISTS alunos (
    id_aluno       INT AUTO_INCREMENT PRIMARY KEY,
    nome           VARCHAR(100) NOT NULL,
    cpf            VARCHAR(14)  NOT NULL UNIQUE,
    telefone       VARCHAR(20),
    data_nascimento DATE         NOT NULL,
    endereco       VARCHAR(150),
    id_plano       INT          NOT NULL,
    email          VARCHAR(100),
    data_cadastro  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_plano) REFERENCES planos(id_plano)
);

-- 4. TABELA: professores
CREATE TABLE IF NOT EXISTS professores (
    id_professor  INT AUTO_INCREMENT PRIMARY KEY,
    nome          VARCHAR(100) NOT NULL,
    especialidade VARCHAR(100),
    telefone      VARCHAR(20),
    email         VARCHAR(100),
    registro_cref VARCHAR(20),
    data_cadastro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- 5. TABELA: treinos
CREATE TABLE IF NOT EXISTS treinos (
    id_treino    INT AUTO_INCREMENT PRIMARY KEY,
    id_aluno     INT  NOT NULL,
    id_professor INT  NOT NULL,
    data_treino  DATE NOT NULL,
    descricao    TEXT NOT NULL,
    observacoes  TEXT,
    data_cadastro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_aluno)     REFERENCES alunos(id_aluno),
    FOREIGN KEY (id_professor) REFERENCES professores(id_professor)
);



-- Usuário admin padrão (senha: admin123)
INSERT INTO usuarios (nome, email, senha, nivel)
VALUES ('Administrador', 'admin@controlefit.com', MD5('admin123'), 'admin');

-- Planos de exemplo
INSERT INTO planos (nome_plano, descricao, valor, duracao_meses) VALUES
('Musculação',   'Acesso à sala de musculação',          100.00, 1),
('Hipertrofia',  'Plano focado em ganho de massa',        120.00, 1),
('Funcional',    'Treinamento funcional completo',         90.00, 1),
('Emagrecimento','Plano cardio + musculação',             110.00, 1);
