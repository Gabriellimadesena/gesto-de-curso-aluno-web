
CREATE DATABASE IF NOT EXISTS devweb2 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; USE devweb2;
CREATE TABLE IF NOT EXISTS login ( id INT AUTO_INCREMENT PRIMARY KEY, usuario VARCHAR(50) NOT NULL UNIQUE, senha VARCHAR(50) NOT NULL ) ENGINE=InnoDB;
INSERT IGNORE INTO login (usuario, senha) VALUES ('admin','1234');
CREATE TABLE IF NOT EXISTS curso ( id INT AUTO_INCREMENT PRIMARY KEY, nome VARCHAR(100) NOT NULL, duracao INT NOT NULL ) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS aluno ( id INT AUTO_INCREMENT PRIMARY KEY, nome VARCHAR(100) NOT NULL, matricula VARCHAR(20) NOT NULL, curso_id INT NOT NULL, FOREIGN KEY (curso_id) REFERENCES curso(id) ON DELETE NO ACTION ON UPDATE NO ACTION ) ENGINE=InnoDB;
INSERT INTO curso (nome,duracao) VALUES ('Engenharia de Software',3600),('Análise e Desenvolvimento de Sistemas',2400),('Redes de Computadores',2000);
INSERT INTO aluno (nome,matricula,curso_id) VALUES ('Ana Souza','2025001',1),('Bruno Lima','2025002',1),('Carla Nunes','2025101',2),('Diego Alves','2025201',3);
