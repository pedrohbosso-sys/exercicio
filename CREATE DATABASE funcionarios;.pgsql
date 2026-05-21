CREATE DATABASE funcionarios; -- cria o database 

--Cria a tabela funcionarios com os campos ID, NOME, CARGO E SALARIO
CREATE TABLE funcionariosEMP (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cargo VARCHAR(50) NOT NULL,
    salario NUMERIC(10,2) NOT NULL
);

--Insere os resultados na tabela funcionario, cada campo com seu dado especifico
INSERT INTO funcionariosEMP
(nome, cargo, salario)
VALUES
('Pedro Silva', 'Desenvolvedor', 3500.00),
('Maria Souza', 'Designer', 2800.00),
('João Lima', 'Gerente', 5200.00);


--Visualiza a tabela
SELECT * from funcionariosEMP;

--Atualiza a tabela no campo salario da primeira pessoa id = 1
UPDATE funcionariosEMP
SET salario = 4000.00
WHERE id = 1;

--Delete a 2 pessoa da tabela funcionarios id =2
DELETE FROM funcionariosEMP
WHERE id = 2;