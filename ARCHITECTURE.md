# Arquitetura

## Decisão 01 — PHP monolítico e PostgreSQL no Docker

**Status:** aceita. **Data:** 30/11/2026.

A atividade tem uma janela de duas horas. A prioridade é fechar um fluxo de chamados que possa ser demonstrado e validado. O MVP usará PHP com HTML renderizado no servidor, sessões nativas e PDO. O PostgreSQL ficará em um serviço do Docker Compose. O ambiente PHP também terá um contêiner com `pdo_pgsql` para reproduzir a execução sem depender da instalação de PHP no Windows.

O roteiro sugere MySQL como referência. A escolha do PostgreSQL segue a experiência de trabalho com Docker e mantém o modelo relacional, as consultas parametrizadas e o uso de PDO. Um framework ou um front-end separado aumentariam o custo de configuração e integração para este escopo.

## Estrutura de pastas

| Caminho | Responsabilidade |
|---|---|
| `docs/PRD.md` | Objetivo, requisitos e escopo do produto |
| `specs/` | Regras verificáveis, critérios de aceite e rastreabilidade |
| `public/` | Ponto de entrada HTTP e recursos públicos |
| `src/` | Sessão, autorização, validação, acesso a dados e fluxos |
| `views/` | Páginas e formulários HTML, com escape na saída |
| `database/` | Esquema PostgreSQL e inicialização dos dados fictícios |
| `tests/` | Verificações em PHP CLI, separadas da aplicação |

Uma requisição passa pela entrada pública, pelas verificações da operação, pela consulta PDO e pela renderização da página. O banco impõe as restrições de integridade. O back-end valida as permissões e as regras do fluxo antes de consultar ou alterar os dados.

## Execução

O serviço `db` tem volume persistente e verifica a própria disponibilidade. A porta publicada fica vinculada ao endereço local. O PHP usa o nome `db` na rede interna do Compose. O esquema inicial é aplicado na criação do volume. O script PHP de dados fictícios pode ser repetido.
