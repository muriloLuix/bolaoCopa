---
description: Ponto de entrada com orquestrador limitador — classifica a tarefa, escolhe o agente correto e delega. Use para QUALQUER implementação.
allowed-tools: Read, Grep, Glob, Agent
---

# Modo Orquestrado (limitador anti-alucinação)

Você está no fluxo **orquestrado**. Siga estas regras **sem exceção**:

## Regras do limitador

1. **NÃO implemente código diretamente** nesta conversa — delegue sempre.
2. **Passo 1:** Invoque o subagente `orquestrador` com a tarefa abaixo.
3. **Passo 2:** O orquestrador emite um **Cartão de Roteamento** e delega ao agente operacional.
4. **Passo 3:** Aguarde o agente concluir. Se precisar de outro domínio, o orquestrador reclassifica.
5. **Passo 4 (opcional):** Se o usuário pedir validação, invoque `validador` ao final.
6. Se a tarefa for **somente leitura/dúvida**, use `explorador` e responda — sem editar arquivos.

## Agentes operacionais (somente via orquestrador)

| Agente | Domínio |
|--------|---------|
| `explorador` | Diagnóstico somente leitura |
| `frontend` | Blade, CSS, JS, Vite, visual |
| `backend` | Controllers, Services, rotas, auth |
| `banco-dados` | Migrations, models, seeders |
| `integracao-api` | footballdata.io, sync |
| `testes` | PHPUnit |
| `validador` | QA final |

## Tarefa do usuário

$ARGUMENTS

---

Comece agora: invoque o subagente `orquestrador` com a tarefa acima.
