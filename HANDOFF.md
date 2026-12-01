# Handoff

Leia o [PRD](docs/PRD.md), as [specs](specs/README.md) e a [arquitetura](ARCHITECTURE.md) antes de continuar. O [planejamento](PLANEJAMENTO.md) delimita cada entrega e a [segurança](SEGURANCA.md) vincula os controles às especificações.

## Estado do repositório

- Estrutura de SDD, ambiente PostgreSQL, esquema, inicialização fictícia e testes de integração do banco.
- Cadastro, login, logout e áreas privadas por perfil, com testes HTTP.
- O próximo incremento é o fluxo de chamados e o painel por perfil.

## Continuidade

1. Inicie o banco e rode a inicialização e o teste conforme o [README](README.md).
2. Rode os testes HTTP de [identidade](specs/01-dados-e-identidade.md) conforme o README.
3. Implemente chamados e painel pela [spec 02](specs/02-chamados-e-painel.md). Aplique os controles no back-end antes de liberar cada ação.
4. Complete as [verificações de segurança](specs/03-verificacoes-de-seguranca.md). Ao final, consolide os principais prompts em `PROMPTS.md` e os resultados observados em `TESTES.md`.
