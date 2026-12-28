-- ============================================================================
-- Usuários MySQL com MENOR PRIVILÉGIO para o Café ao Ponto.
-- Execute como administrador do MySQL (ex.: root no XAMPP), DEPOIS de importar
-- banco_de_dados.sql. ANTES de executar, nas duas linhas CREATE USER abaixo troque o texto
-- SUBSTITUA_POR_UMA_SENHA_FORTE por senhas fortes e DIFERENTES entre si.
-- NUNCA execute este arquivo sem trocar o texto de exemplo, e NUNCA publique a versão
-- com as senhas reais no Git (edite só a sua cópia local).
-- Depois coloque o mesmo usuário/senha no arquivo .env (DB_USUARIO / DB_SENHA).
-- ============================================================================

-- 1) Usuário usado pelo SITE no dia a dia: só o que o código realmente precisa.
CREATE USER IF NOT EXISTS 'cafe_app'@'localhost' IDENTIFIED BY 'SUBSTITUA_POR_UMA_SENHA_FORTE';
GRANT SELECT, UPDATE         ON cafe_ao_ponto.usuarios          TO 'cafe_app'@'localhost'; -- login; UPDATE só p/ atualizar hash
GRANT SELECT, INSERT, DELETE ON cafe_ao_ponto.lembrar_me_tokens TO 'cafe_app'@'localhost';
GRANT SELECT, INSERT, DELETE ON cafe_ao_ponto.tentativas_login  TO 'cafe_app'@'localhost';

-- 2) Usuário usado SOMENTE pelo script de criação do administrador (CLI).
--    Informe-o no .env em DB_CLI_USUARIO / DB_CLI_SENHA e REMOVA-O depois:
--        DROP USER 'cafe_cli'@'localhost';
CREATE USER IF NOT EXISTS 'cafe_cli'@'localhost' IDENTIFIED BY 'SUBSTITUA_POR_UMA_SENHA_FORTE';
GRANT SELECT, INSERT, UPDATE ON cafe_ao_ponto.usuarios TO 'cafe_cli'@'localhost';

FLUSH PRIVILEGES;
