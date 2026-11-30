CREATE DATABASE IF NOT EXISTS albergue CHARACTER SET utf8mb4;
USE albergue;

CREATE TABLE quartos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(60) NOT NULL,
  capacidade TINYINT NOT NULL,          
  tem_banheiro TINYINT(1) NOT NULL      
);

CREATE TABLE vagas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  quarto_id INT NOT NULL,
  numero VARCHAR(10) NOT NULL,
  tipo_cama ENUM('beliche_cima','beliche_baixo','solteiro') NOT NULL,
  perto_porta TINYINT(1) NOT NULL DEFAULT 0,
  perto_janela TINYINT(1) NOT NULL DEFAULT 0,
  sol ENUM('manha','tarde','nenhum') NOT NULL DEFAULT 'nenhum',
  observacoes VARCHAR(255) NULL,
  preco_diaria DECIMAL(8,2) NOT NULL,
  FOREIGN KEY (quarto_id) REFERENCES quartos(id)
);

CREATE TABLE reservas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vaga_id INT NOT NULL,
  cliente_nome VARCHAR(100) NOT NULL,
  cliente_email VARCHAR(120) NOT NULL,
  data_inicio DATE NOT NULL,
  dias INT NOT NULL,
  data_fim DATE NOT NULL,
  valor DECIMAL(10,2) NOT NULL,
  cartao_final CHAR(4) NOT NULL,       
  status ENUM('ativa','cancelada') NOT NULL DEFAULT 'ativa',
  criada_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (vaga_id) REFERENCES vagas(id)
);
