# MindPanel

Sistema web para consulta de CPF e CNPJ.

## Como rodar o sistema

1.  **Banco de dados:**
    *   Crie um banco de dados MySQL chamado `mindpanel_db`.
    *   Importe o arquivo `database.sql` para criar as tabelas e o usuário administrador padrão.

2.  **Configuração:**
    *   Abra o arquivo `includes/conexao.php` e configure os dados de acesso ao seu banco de dados (usuário e senha).

3.  **Servidor:**
    *   Inicie um servidor PHP na raiz do projeto.
    *   Acesse o sistema pelo seu navegador.

## Acesso

*   **Admin:**
    *   **Email:** admin@mindpanel.com
    *   **Senha:** admin (a senha no banco é um hash de exemplo, você deve criar um sistema para o primeiro acesso ou trocar a senha)
