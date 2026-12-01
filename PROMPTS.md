# Principais prompts usados

Os trechos abaixo condensam os pedidos feitos ao Codex durante a atividade.

| Etapa | Pedido | Resultado |
|---|---|---|
| Leitura e delimitação | Ler o PDF da atividade, delimitar o que entra em duas horas, propor uma checklist e indicar o que pode ser delegado à IA. | Plano por etapas, priorizando permissões e evidências de validação. |
| Repositório e organização | Criar o repositório, preparar um README simples e sugerir quatro marcos para os commits. | Repositório privado, documentação inicial e histórico planejado por entrega. |
| Decisões e especificações | Estruturar o projeto com SDD simplificado, usar PostgreSQL no Docker, consolidar os requisitos em um PRD e definir arquitetura, handoff e specs. | Modelo relacional, scripts de inicialização, PRD, specs e documentação técnica. |
| Estratégia de validação | Transformar a checklist em testes simples em PHP, em módulo separado, e manter a conferência manual. | Suíte de banco, HTTP e regras de segurança sem framework externo. |
| Implementação incremental | Iniciar a próxima etapa, revisar as mudanças e publicar cada etapa após aprovação. | Cadastro e sessão primeiro. Chamados e painel por perfil depois. |
| Auditoria e entrega | Prosseguir para o último marco depois de publicar o fluxo de chamados e painel. | Revisão dos controles, regressões de autorização e sessão, evidências e roteiro de demonstração. |

## Decisões revisadas durante o trabalho

- A sugestão inicial de MySQL pelo Laragon foi substituída pela escolha do aluno de usar PostgreSQL com Docker. A aplicação continuou em PHP com PDO, conforme os controles previstos na atividade.
- O escopo funcional foi detalhado nas specs antes da implementação. A interface recebe as ações calculadas pelo servidor e o banco revalida autoria e estado nas gravações.
- O relatório de testes reúne resultados observados em execução. A demonstração individual tem um roteiro próprio para conferência.
