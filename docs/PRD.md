# PRD — Sistema seguro de chamados

## Objetivo

Uma equipe interna de suporte precisa centralizar solicitações que hoje chegam por mensagens. O MVP permite que funcionários abram e acompanhem chamados e que a administração registre o atendimento. O sucesso é demonstrar o fluxo completo com dados persistidos e acesso limitado às permissões de cada usuário.

## Requisitos funcionais

| ID | Requisito |
|---|---|
| RF01 | O cadastro público recebe nome, e-mail único, senha e confirmação. O perfil resultante é sempre funcionário. A conta de administrador é criada pelo script de inicialização. |
| RF02 | O login valida as credenciais, inicia uma sessão autenticada e leva o usuário à área do próprio perfil. O logout encerra a sessão. |
| RF03 | Um funcionário abre e consulta apenas os próprios chamados, acompanha o atendimento e pode editar ou excluir os seus enquanto estiverem pendentes. Um administrador consulta todos, identifica o autor, registra uma resposta e pode excluir qualquer chamado. |
| RF04 | Todo chamado nasce pendente. Somente o administrador altera o status no fluxo **Pendente → Em atendimento → Resolvido**. Em atendimento e resolvidos ficam disponíveis ao funcionário somente para consulta. |
| RF05 | O painel exibe a lista de chamados e os totais de pendentes, em atendimento e resolvidos calculados no banco, considerando os chamados próprios para funcionários e todos para administradores. |

Cada chamado registra título, descrição, categoria (hardware, software, rede ou outros), prioridade (baixa, média ou alta), status, resposta administrativa, data de abertura e autor. A data de atualização permite registrar quando houve mudança.

## Requisitos não funcionais e de segurança

| ID | Requisito |
|---|---|
| RNF01 | A aplicação integra páginas web, back-end PHP e persistência relacional, com relação de um usuário para muitos chamados. |
| RNF02 | A instalação deve ser reproduzível localmente, com inicialização do banco e dados integralmente fictícios. |
| RS01 | Senhas devem ser armazenadas como hashes gerados por `password_hash()` e verificadas com `password_verify()`. |
| RS02 | Páginas privadas devem validar a sessão no servidor. |
| RS03 | A autorização das operações deve considerar o perfil autenticado no servidor. |
| RS04 | Consultas que recebem dados devem usar PDO e parâmetros vinculados. |
| RS05 | Conteúdo inserido em HTML deve receber escape no contexto de saída. |
| RS06 | Operações de funcionário sobre chamados devem validar a propriedade do registro. |
| RS07 | Operações que alteram dados devem exigir token CSRF válido. |
| RS08 | A aplicação deve regenerar o ID da sessão no login e invalidar a sessão no logout. |
| RS09 | Dados de entrada devem ser validados no servidor. |
| RS10 | O cadastro público deve impedir que o usuário atribua a si mesmo o perfil administrativo. |

## Funcionalidades opcionais

Bloqueio temporário após erros sucessivos de login, trilha de auditoria, expiração por inatividade, busca, filtros e paginação ficam para depois do MVP. A suíte automatizada faz parte da execução do projeto e complementa a demonstração da atividade.
