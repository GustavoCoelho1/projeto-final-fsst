# Validação individual da aprendizagem

1. **Qual é a diferença entre autenticação e autorização?** A autenticação identifica quem é o usuário. A autorização define o que esse usuário pode fazer no sistema.

2. **Por que as senhas não devem ser armazenadas em texto puro?** Porque qualquer pessoa com acesso ao banco, seja um invasor ou alguém de dentro da organização, poderia ler essas senhas e usá-las indevidamente. Por isso, o sistema armazena apenas o hash da senha.

3. **Qual é a diferença entre hashing e criptografia?** O hash gera um valor que pode ser usado para conferir a senha, sem precisar recuperar o texto original. A criptografia é reversível para quem tem a chave adequada.

4. **Como o sistema identifica o usuário autenticado?** O navegador envia o cookie com o identificador da sessão. O servidor usa essa sessão para recuperar o ID do usuário e consultar seu perfil no banco. O token CSRF tem outra função: validar o envio dos formulários.

5. **Em qual arquivo é realizada a verificação das permissões?** A verificação começa em [`public/index.php`](public/index.php), que protege as páginas privadas e confere o perfil. Para as ações sobre chamados, [`src/ticket_page.php`](src/ticket_page.php) aplica as regras de perfil, autoria e status definidas em [`src/tickets.php`](src/tickets.php).

6. **Por que ocultar um botão não impede uma operação indevida?** Porque o usuário pode alterar o HTML da página pelo DOM ou chamar diretamente a ação associada ao botão. Por isso, o servidor precisa verificar a permissão antes de executar a operação.

7. **O que acontece se um funcionário alterar o ID de um chamado na URL?** Ele só consegue abrir outro chamado se também for o autor daquele registro. Se o chamado pertencer a outra pessoa, o servidor retorna 404 e não exibe os dados.

8. **Como prepared statements ajudam a prevenir SQL Injection?** Eles separam a instrução SQL dos valores enviados pelo usuário. O PDO vincula esses valores como parâmetros, então o banco os trata como dados, sem interpretá-los como parte do comando.

9. **Qual é a finalidade de um token CSRF?** Ele protege contra requisições que um site externo tenta disparar usando a sessão da pessoa. O servidor compara o token recebido no formulário com o da sessão e só aceita a operação se os dois coincidirem.

10. **Como sua aplicação impede que um funcionário se torne administrador?** O cadastro público sempre cria a conta com o perfil de funcionário, definido no servidor. A conta de administrador é criada pelo script de inicialização e não existe uma rota pública para criá-la ou mudar o próprio perfil.

11. **Por que a validação de formulários no front-end não é suficiente?** Porque o usuário pode alterar o DOM ou o JavaScript e enviar dados que a interface normalmente recusaria. Por isso, o servidor valida os dados novamente antes de processá-los.

12. **Como você garante que o logout encerra a sessão?** O servidor limpa os dados da sessão, destrói a sessão atual e manda expirar o cookie de sessão no navegador. Depois disso, uma página privada exige um novo login.

13. **Qual vulnerabilidade a IA identificou durante a auditoria?** Os testes da auditoria não confirmaram uma vulnerabilidade nos cenários avaliados. A IA encontrou pontos para reforçar e ajustou o código para exigir login por padrão nas rotas privadas e interromper a operação se a sessão não puder ser iniciada.

14. **Qual decisão sugerida pela IA você precisou revisar ou modificar?** A IA sugeriu inicialmente usar MySQL com Laragon. Eu preferi usar PostgreSQL com Docker porque esse ambiente já fazia parte do meu fluxo e facilita subir e reproduzir o banco.

15. **Como você demonstraria que o controle de acesso funciona corretamente?** Eu entraria como funcionário e mostraria que consigo acessar meus próprios chamados, mas que o painel administrativo fica bloqueado. Depois entraria como administrador para mostrar que a mesma área abre com o perfil correto. Também mostraria os testes automatizados que conferem essas permissões.
