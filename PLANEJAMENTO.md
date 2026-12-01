# Planejamento

O projeto usa **SDD simplificado**, desenvolvimento orientado por especificações. A ordem é consolidar o produto no [PRD](docs/PRD.md), detalhar o aceite nas [specs](specs/README.md), implementar por entregas e registrar evidências dos testes. O objetivo é entregar um MVP demonstrável dentro das duas horas da atividade.

| Janela | Marco de entrega | Critério para fechar | Commit sugerido |
|---|---|---|---|
| 00–25 min | Base especificada e banco disponível | PRD, specs e decisões revisáveis. PostgreSQL inicializado, contas fictícias carregadas e teste de integração do banco executado. | `Define as especificações e prepara o banco de dados` |
| 25–50 min | Identidade e sessão | Cadastro de funcionário, login, logout e acesso privado demonstráveis. Cobertura automatizada das regras já implementadas. | `Implementa cadastro, autenticação e sessões` |
| 50–80 min | Fluxo de chamados por perfil | Funcionário abre e acompanha o chamado. Administrador vê o autor, responde e atualiza o status. Matriz de permissões e contadores validados. | `Implementa chamados e painel por perfil` |
| 80–120 min | Auditoria e entrega | Revisar e executar as verificações, corrigir falhas, registrar evidências reais e preparar a demonstração. Reservar os últimos 15 minutos para conferência e envio. | `Valida a segurança e finaliza a entrega` |

O histórico acompanha os marcos. O quarto marco registra os [principais prompts](PROMPTS.md) e os [resultados automatizados](TESTES.md). A validação individual inclui a demonstração manual e a preparação para as 15 perguntas do enunciado.
