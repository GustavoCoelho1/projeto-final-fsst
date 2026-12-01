# Chamados e painel

| Ação | Funcionário | Administrador |
|---|---|---|
| Consultar painel e detalhes | Apenas chamados próprios | Todos, com identificação do autor |
| Abrir | Como autor autenticado, com status pendente | — |
| Editar título, descrição, categoria e prioridade | Apenas se próprio e pendente | — |
| Responder e avançar status | — | Qualquer chamado |
| Excluir | Apenas se próprio e pendente | Qualquer chamado |

## Aceite

- A abertura válida persiste o chamado com o autor da sessão. Categoria e prioridade devem pertencer aos conjuntos definidos no PRD.
- O servidor aplica o fluxo `pendente` → `em_atendimento` → `resolvido`. Alterações administrativas de resposta podem ocorrer sem mudança de status.
- Leitura, atualização e exclusão devem respeitar a matriz mesmo quando solicitadas diretamente ao servidor. Edição ou exclusão por funcionário exige que a condição de pendência ainda seja verdadeira no momento da gravação.
- Lista e contadores são consultados com o mesmo recorte de registros. Os três contadores mostram zero quando não houver chamados no respectivo status.
- Formulários de alteração usam POST e token CSRF. Título, descrição, resposta e demais dados exibidos em HTML passam pelo escape de saída.
