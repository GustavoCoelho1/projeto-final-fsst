# Sistema seguro de chamados

Atividade final de Desenvolvimento Full Stack do IFSP Guarulhos. O projeto será um sistema interno de suporte técnico, desenvolvido em PHP com PDO e PostgreSQL no Docker.

## Escopo

- Funcionários poderão abrir e acompanhar seus próprios chamados. A edição e a exclusão serão permitidas enquanto o chamado estiver pendente.
- Administradores poderão consultar todos os chamados, identificar os autores, registrar respostas, atualizar o status e excluir chamados.
- O painel exibirá a quantidade de chamados por status conforme as permissões de cada perfil.
- O servidor verificará a sessão, o perfil e a propriedade do chamado em cada ação protegida.

## Desenvolvimento

Usamos **SDD simplificado**, desenvolvimento orientado por especificações, para entregar um MVP em duas horas. O [PRD](docs/PRD.md) define o produto e as [specs](specs/README.md) detalham as regras e o aceite.

Veja também a [arquitetura](ARCHITECTURE.md), os [quatro marcos](PLANEJAMENTO.md), os [controles de segurança](SEGURANCA.md) e o [handoff](HANDOFF.md).

## Banco local

Com o Docker em execução, copie `.env.example` para `.env`. No PowerShell, use `Copy-Item .env.example .env` na primeira instalação. As credenciais são fictícias e destinadas ao uso local.

```sh
docker compose up -d --wait db
docker compose build php
docker compose run --rm php php database/seed.php
docker compose run --rm php php tests/run.php
```

O banco fica disponível em `127.0.0.1:55432` por padrão. O script cria as contas fictícias `carlos@example.test`, `mariana@example.test` e `roberto@example.test` com a senha `APP_DEMO_PASSWORD` do arquivo `.env`.

## Aplicação local

```sh
docker compose up -d --wait php
docker compose exec -T php php tests/run.php --http
```

Acesse <http://localhost:8080>. Entre como Carlos para abrir, editar e acompanhar os próprios chamados e como Roberto para consultar a fila, registrar respostas e avançar o status. Cada painel exibe totais por status de acordo com o perfil. A suíte HTTP testa os fluxos com contas fictícias. Se a porta 8080 estiver em uso, defina `APP_WEB_PORT` no `.env` e use a porta escolhida no navegador.

Consulte [os resultados dos testes e o roteiro de demonstração](TESTES.md) e [os principais prompts](PROMPTS.md).
