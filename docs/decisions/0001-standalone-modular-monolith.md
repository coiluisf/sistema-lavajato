# ADR 0001: Monólito Modular Independente (Não Multi-Tenant)

## Contexto

Sistema Lava Jato será vendido e instalado individualmente para cada cliente. Precisa decidir:

1. Arquitetura de software (monólito vs. microserviços)
2. Modelo de dados (multi-tenancy vs. instalações independentes)
3. Hospedagem (cloud nativa vs. shared hosting tradicional)

## Decisão

**Adotaremos um monólito modular com instalações independentes (não multi-tenancy).**

### Características:
- ✅ Um repositório Git com código reutilizável
- ✅ Um banco de dados por cliente
- ✅ Um domínio por cliente
- ✅ Um `.env` por cliente
- ✅ Estrutura modular interna para organização
- ❌ Sem `empresa_id` ou `tenant_id`
- ❌ Sem isolamento via middleware/policies
- ❌ Sem sistema de tenants nativo

## Razões

### 1. Simplicidade Operacional
- Hospedagem em Hostinger (shared hosting)
- Sem Docker, Redis, ou infraestrutura complexa
- Cada cliente é responsável por seu banco/domínio
- Menos variáveis em produção

### 2. Segurança de Dados
- Isolamento físico de banco de dados
- Nenhuma chance de cross-contamination de dados
- Backup granular por cliente
- LGPD compliance mais simples (cliente controla seus dados)

### 3. Manutenção
- Atualizações: aplica em cada instalação via migrations
- Rollback: fácil (cada cliente é independente)
- Debugging: sem complexidade de isolamento
- Alterações de schema: simples (um banco)

### 4. Performance
- Sem overhead de filtros de tenant
- Sem índices adicionais de isolamento
- Queries simples e previsíveis
- Cache sem complexidade de isolamento

### 5. Customização
- Futuro: cliente pode customizar código localmente
- Sem conflito com atualizações (cliente decidiu não atualizar)
- Dados do cliente nunca no código (sempre em config)

## Padrão de Instalação

```
Cliente A
├── dominio: sistema.lavajatoalpha.com.br
├── banco: lavajatoalpha_db
├── .env: APP_NAME=Lava Jato Alpha
└── dados: 100% isolado

Cliente B
├── dominio: sistema.lavajatobeta.com.br
├── banco: lavajatobeta_db
├── .env: APP_NAME=Lava Jato Beta
└── dados: 100% isolado
```

## Estrutura Interna

Monólito organizado em **módulos** (não tenants):

```
app/
├── Domain/
│   └── Shared/              (recurso compartilhado internamente)
├── Http/
├── Livewire/
├── Models/
├── Services/
```

Cada módulo futuro (Identity, Customers, etc.) segue o mesmo padrão.

## Alternativas Rejeitadas

### ❌ Multi-Tenancy Nativa
- **Problema**: Adiciona camada de isolamento desnecessária
- **Complexidade**: Mais queries, mais índices, mais bugs
- **Custo**: Mais processamento por requisição
- **Risco**: Compartilhamento acidental de dados

### ❌ Microserviços
- **Problema**: Overkill para domínio simples
- **Incompatível**: Hostinger não suporta facilmente
- **Complexidade**: Network latency, circuit breakers, sync
- **Operacional**: Múltiplos bancos, múltiplos deploys

### ❌ SaaS com Planos
- **Fora do escopo**: Cliente controla instalação
- **Complexidade**: Billing, metering, usage tracking
- **Legal**: LGPD compliance mais complexo

## Implicações

### ✅ Facilitador
- Código simples e previsível
- Testes unitários sem mock de tenant
- Queries diretas sem filtros
- Migrations lineares

### ⚠️ Responsabilidade do Cliente
- Gera próprio backup (ou usa ferramentas Hostinger)
- Gerencia próprio domínio
- Aplica próprias atualizações (com documentação)
- Configura dados do estabelecimento via Settings

### ✅ Desenvolvedor
- Código reutilizável (mesmo repositório)
- Suporte mais simples (cliente A ≠ cliente B)
- Correções aplicadas por migrations
- Versioning de banco por migrations

## Validação

Este ADR será validado:

1. ✅ No código: Nenhum `empresa_id` ou `tenant_id`
2. ✅ No banco: Schema simples, sem isolamento
3. ✅ Na documentação: Seções sobre instalação independente
4. ✅ Nos testes: Sem mock de multi-tenancy

---

**Status**: Aprovado
**Decidido em**: 30/07/2026
**Implementado em**: Fase 0
**Revisado em**: —
