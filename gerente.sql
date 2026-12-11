USE aula12;
INSERT INTO usuarios (nome,email,senha,tipo)
VALUES ('Gerente','gerente@teste.com',SHA2('123456',256),'gerente');
