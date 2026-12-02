# Autenticação Corporativa

Projeto de estudo em PHP para autenticação de usuários e controle de permissões em um portal corporativo.

Este é meu primeiro contato com PHP. O HTML das páginas foi gerado com ajuda de inteligência artificial, mas todo o backend foi desenvolvido por mim.

## Funcionalidades

- Login e encerramento de sessão.
- Rotinas de cadastro e gerenciamento de usuários em `users.php`.
- Perfis de acesso: Administrador, Gestor e Funcionário.
- Senhas armazenadas com hash Argon2id.
- Persistência de dados em MySQL.

## Como executar localmente

1. Tenha PHP 8 ou superior com as extensões `mysqli` e suporte a Argon2id, além de um servidor MySQL.
2. Crie um banco de dados chamado `php`.
3. Confira a conexão em `users.php`. O código atual usa MySQL em `localhost`, usuário `root` e senha vazia para o ambiente local.
4. Na pasta do projeto, execute `php -S localhost:8000`.
5. Acesse `http://localhost:8000` no navegador.

A tabela de usuários é criada automaticamente na primeira execução. O processamento das ações de gerenciamento em `usersController.php` ainda está em desenvolvimento. Este projeto é um exercício de aprendizagem e ainda não foi preparado para uso em produção.
