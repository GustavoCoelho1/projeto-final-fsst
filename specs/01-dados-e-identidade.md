# Dados e identidade

## Modelo

- `users` tem chave primária, nome, e-mail único, hash de senha, perfil e data de criação. E-mails são normalizados para minúsculas. Perfil assume `funcionario` como padrão e aceita também `administrador`.
- `tickets` tem chave primária, `user_id` obrigatório associado a `users`, título, descrição, categoria, prioridade, status, resposta opcional e datas de criação e atualização. O status padrão é `pendente`.
- Use inteiros gerados pelo banco para IDs, texto para dados de tamanho variável, `CHECK` para conjuntos fechados e `TIMESTAMPTZ` para datas. Restrições de nulidade e unicidade completam a validação da aplicação.
- O banco deve ser inicializado com Carlos e Mariana como funcionários com chamados distintos e Roberto como administrador. A inicialização deve poder ser repetida sem duplicar as contas ou chamados de demonstração.

## Aceite

- Cadastro válido cria um funcionário com hash de senha. E-mail repetido, nome vazio e confirmação divergente são rejeitados.
- Login válido cria uma sessão com ID regenerado e redireciona ao painel correspondente ao perfil. Senha incorreta mantém o visitante desautenticado.
- Uma página privada exige sessão ativa. Depois do logout, só um novo login libera o acesso.
