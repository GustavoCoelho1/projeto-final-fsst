# Handoff

Leia o [PRD](docs/PRD.md), as [specs](specs/README.md) e a [arquitetura](ARCHITECTURE.md) antes de continuar. O [planejamento](PLANEJAMENTO.md) delimita cada entrega e a [segurança](SEGURANCA.md) vincula os controles às especificações.

## Estado do repositório

- Estrutura de SDD, ambiente PostgreSQL, esquema, inicialização fictícia e primeiro teste de integração do banco.
- O próximo incremento é cadastro, login, logout e sessão, seguido pelos fluxos de chamados e painel.
- O repositório remoto já existe. O primeiro commit depende da aprovação do diff.

## Continuidade

1. Inicie o banco e rode a inicialização e o teste conforme o [README](README.md).
2. Implemente identidade pelos critérios da [spec 01](specs/01-dados-e-identidade.md) e acrescente os testes correspondentes no mesmo incremento.
3. Implemente chamados e painel pela [spec 02](specs/02-chamados-e-painel.md). Aplique os controles no back-end antes de liberar cada ação.
4. Complete as [verificações de segurança](specs/03-verificacoes-de-seguranca.md). Ao final, consolide os principais prompts em `PROMPTS.md` e os resultados observados em `TESTES.md`.
