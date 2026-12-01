# Testes e validação

## Execução

Com o projeto iniciado conforme o [README](README.md), execute:

```sh
docker compose exec -T php php tests/run.php --http
```

Em 30/11/2026, **16 de 16 testes automatizados passaram** com PHP 8.4 e PostgreSQL 16 no Docker. O mesmo resultado foi reproduzido em um projeto Docker isolado, com volume novo e inicialização dos dados a partir do zero. A verificação de sintaxe dos arquivos PHP também passou. A suíte usa contas fictícias, limpa os registros que cria pelo fluxo web e reverte as transações dos testes diretos no banco.

## Evidência dos 12 itens da atividade

| Nº | Item | Resultado manual | Evidência automatizada ou revisão de código |
|---|---|---|---|
| 01 | Acesso sem login | Aprovado | A página privada redirecionou o visitante para o login. |
| 02 | Credenciais inválidas | Aprovado | O login com senha fictícia incorreta retornou 401 e o visitante continuou sem acesso. |
| 03 | Armazenamento de senhas | Aprovado | As três contas iniciais e a conta cadastrada no teste tiveram hashes verificados com `password_verify()`. |
| 04 | Propriedade do chamado | Aprovado | A consulta de detalhes devolveu o chamado à autora e ao administrador, e o omitiu no escopo do outro funcionário. A escrita também conferiu a autoria. |
| 05 | Perfil no cadastro | Aprovado | O cadastro público persistiu o perfil de funcionário. A revisão do código confirmou que o perfil é fixado no servidor. |
| 06 | Área administrativa | Aprovado | O painel abriu para Roberto e retornou 403 no perfil de funcionário. |
| 07 | Alteração de status | Aprovado | A política reservou a ação de atendimento à administração. No fluxo HTTP, Roberto avançou de pendente até resolvido, passando por em atendimento. |
| 08 | Consultas SQL | Aprovado | A revisão confirmou parâmetros vinculados para entradas de usuário. Um texto com apóstrofo foi persistido integralmente no teste de banco. |
| 09 | Saída HTML | Aprovado | Uma descrição com marcação HTML inerte apareceu escapada no detalhe do chamado. |
| 10 | CSRF | Aprovado | O teste da função distinguiu token ausente, divergente e válido. O teste HTTP recebeu 403 ao enviar o logout sem token. |
| 11 | Restrição de edição | Aprovado | A matriz cobriu os três estados. O PostgreSQL recusou edição e exclusão de chamado em atendimento pelo próprio funcionário. |
| 12 | Logout | Aprovado | O formulário válido encerrou a sessão, removeu o cookie e voltou a exigir login para abrir a página privada. |

**Conferência manual realizada e informada pelo aluno** — 12 aprovados, 0 falhas e 0 não testados.

## Roteiro de demonstração individual

1. Abra a aplicação como visitante e confira o redirecionamento de uma área privada. Entre como Carlos e mostre os contadores do painel.
2. Abra um chamado fictício e edite o título enquanto estiver pendente. Compare o painel de Mariana em outra sessão para demonstrar o recorte por autor.
3. Entre como Roberto, localize o chamado, registre uma resposta e avance para em atendimento. Na sessão de Carlos, confira a resposta e o modo de consulta. Como Roberto, avance para resolvido e confira os contadores.
4. Encerre a sessão e confira que o painel volta a exigir login. No código, aponte [sessão e CSRF](src/session.php), [cadastro e hash](src/identity.php), [proteção de rotas](public/index.php) e [autorização e consultas parametrizadas](src/tickets.php).
