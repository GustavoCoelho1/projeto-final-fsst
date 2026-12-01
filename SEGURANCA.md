# Segurança

Os controles abaixo foram derivados do [PRD](docs/PRD.md). O aceite de cada controle acompanha a implementação. A evidência dos 12 itens da atividade segue a [spec de verificações](specs/03-verificacoes-de-seguranca.md).

| Controle | Implementação prevista e justificativa |
|---|---|
| RS01 — Senhas | Usar `password_hash()` e `password_verify()`. O banco recebe o hash da senha. |
| RS02 — Páginas privadas | Validar a sessão antes de acessar dados privados ou processar operações protegidas. |
| RS03 — Perfis | Resolver o perfil no servidor e verificar a permissão da ação antes de executá-la. |
| RS04 — SQL | Usar parâmetros em consultas PDO. Categorias, prioridades e status têm conjuntos fechados. |
| RS05 — HTML | Escapar dados na saída com `htmlspecialchars()` para conteúdo textual e atributos HTML entre aspas. |
| RS06 — Propriedade | Usar o identificador da sessão para limitar o escopo de consulta, edição e exclusão do funcionário. Condicionar alterações ao estado pendente no banco. |
| RS07 — CSRF | Gerar token aleatório associado à sessão e validá-lo no servidor antes de qualquer POST que altere dados. |
| RS08 — Sessões | Regenerar o ID no login, invalidar a sessão e remover o cookie no logout. Usar `HttpOnly` e `SameSite=Lax`, com `Secure` sob HTTPS. |
| RS09 — Validação | Validar campos obrigatórios, formato de e-mail, confirmação de senha e valores permitidos no servidor. Reforçar a integridade com restrições no banco. |
| RS10 — Perfil de cadastro | Fixar `funcionario` no cadastro público. Criar o administrador pelo script de inicialização. |

O esquema contém restrições de unicidade, perfil, propriedade referencial e estado. O cadastro e a inicialização fictícia armazenam hashes gerados pela API nativa do PHP. As páginas privadas exigem sessão ativa e o perfil correspondente. Os formulários validam CSRF no servidor e o login regenera o identificador de sessão. As consultas dos funcionários são limitadas ao autor autenticado. A edição ou exclusão pelo funcionário verifica propriedade e pendência na própria operação SQL, inclusive se o administrador mudar o status entre a leitura e a gravação.
