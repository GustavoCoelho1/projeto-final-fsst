# Verificações de segurança

Rode o módulo de testes em ambiente local com dados fictícios. A evidência automatizada usa fluxos HTTP normais, as funções de proteção e consultas à base de teste. A conferência manual complementa as verificações, e `TESTES.md` receberá os resultados ao final.

| Item da atividade | Resultado a verificar | Evidência automatizada prevista |
|---|---|---|
| 01. Visitante em página privada | A página exige autenticação | Resposta HTTP de rota protegida sem sessão |
| 02. Credenciais inválidas | A autenticação falha | Login com senha fictícia incorreta continua sem sessão |
| 03. Armazenamento de senhas | O banco contém hashes | Inspeção do hash e verificação com a API nativa |
| 04. Propriedade do chamado | Funcionário tem acesso apenas a registros próprios | Teste da política de propriedade com Carlos e Mariana e verificação do recorte da listagem |
| 05. Perfil no cadastro | Cadastro público cria funcionário | Cadastro normal seguido de verificação do perfil persistido |
| 06. Área administrativa | Apenas administradores são autorizados | Teste da política com os dois perfis e do acesso permitido por Roberto |
| 07. Alteração de status | Apenas administradores podem avançar o status | Teste da política e da transição administrativa válida |
| 08. Consultas SQL | Entradas são tratadas como dados | Revisão da parametrização e teste de persistência com texto contendo apóstrofo |
| 09. Saída HTML | A marcação aparece como texto | Teste do escape com marcação HTML inerte |
| 10. CSRF | Apenas token válido autoriza a alteração | Teste da função de validação para token ausente, divergente e válido |
| 11. Restrição de edição | Chamado em atendimento é somente leitura para o funcionário | Teste da política com os três estados e da edição permitida quando pendente |
| 12. Logout | A sessão anterior deixa de abrir páginas privadas | Fluxo HTTP de login, acesso, logout e verificação de nova autenticação |

## Critérios de execução

- Use PHP CLI com as extensões já necessárias à aplicação. O executor deve emitir um resultado por caso e código de saída diferente de zero em caso de falha.
- Inclua verificações do cadastro, criação, consulta, edição e exclusão permitidas, resposta e transições de status, integridade do banco e contadores por perfil.
- Registre os resultados de cada forma de verificação. Indique os itens ainda sem evidência e repita os testes afetados por correções.
