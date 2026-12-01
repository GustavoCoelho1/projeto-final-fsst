# Handoff

Leia o [PRD](docs/PRD.md), as [specs](specs/README.md) e a [arquitetura](ARCHITECTURE.md) antes de continuar. O [planejamento](PLANEJAMENTO.md) delimita cada entrega e a [segurança](SEGURANCA.md) vincula os controles às especificações.

## Estado do repositório

- Estrutura de SDD, ambiente PostgreSQL, esquema, inicialização fictícia e testes de integração do banco.
- Cadastro, login, logout e áreas privadas por perfil, com testes HTTP.
- Chamados e painel por perfil, com testes HTTP do fluxo de atendimento.
- O próximo incremento é consolidar a auditoria, os resultados e a entrega.

## Continuidade

1. Inicie o banco e rode a inicialização e o teste conforme o [README](README.md).
2. Rode os testes HTTP de [identidade](specs/01-dados-e-identidade.md) conforme o README.
3. Demonstre os fluxos da [spec 02](specs/02-chamados-e-painel.md) usando as contas fictícias.
4. Complete as [verificações de segurança](specs/03-verificacoes-de-seguranca.md). Ao final, consolide os principais prompts em `PROMPTS.md` e os resultados observados em `TESTES.md`.
