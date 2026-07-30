# CHANGELOG.md — Histórico de Mudanças

Todas as mudanças significativas do Sistema Lava Jato serão documentadas aqui.

O formato é baseado em [Keep a Changelog](https://keepachangelog.com/pt-BR/).

## [0.1.0] — 30/07/2026

### Adicionado (Fase 0 — Fundação)

#### Infraestrutura
- [x] Projeto Laravel 12
- [x] Livewire configurado
- [x] Tailwind CSS configurado
- [x] Vite build system
- [x] Pest para testes
- [x] Laravel Pint para formatação

#### Configurações
- [x] Locale pt_BR
- [x] Timezone America/Sao_Paulo
- [x] Moeda BRL (DECIMAL 15,2)
- [x] Banco de dados padrão (MySQL)

#### Frontend
- [x] Layout administrativo responsivo
- [x] Componentes UI básicos (botão, card, alerta, etc)
- [x] Página de fundação demonstrativa
- [x] Menu lateral com itens futuros (desabilitados)
- [x] Breadcrumb
- [x] Cabeçalho com info de usuário
- [x] Design system com Tailwind
- [x] Responsividade mobile/tablet/desktop

#### Arquitetura
- [x] Estrutura modular preparada
- [x] Service layer pattern
- [x] Policy pattern para autorização
- [x] Model relationships base

#### Documentação
- [x] CLAUDE.md — Orientações para Claude Code
- [x] PROJECT_SPEC.md — Especificação do projeto
- [x] ARCHITECTURE.md — Arquitetura técnica
- [x] DATABASE.md — Convenções de banco
- [x] BUSINESS_RULES.md — Regras de negócio
- [x] ROADMAP.md — Roteiro de fases
- [x] TESTING.md — Estratégia de testes
- [x] SECURITY.md — Segurança
- [x] DEPLOYMENT.md — Publicação em produção
- [x] DISTRIBUTION.md — Instalação para novos clientes
- [x] CHANGELOG.md — Histórico (este arquivo)
- [x] ADR-0001 — Decisão: Monólito modular independente

#### Testes
- [x] Testes básicos da página inicial
- [x] Testes de configuração (locale, timezone)
- [x] Setup do Pest

#### Git
- [x] .gitignore configurado
- [x] README.md melhorado
- [x] Versionamento iniciado

### Alterado

- [x] README.md padrão do Laravel → README customizado

### Removido

- (Nenhuma)

---

## [Unreleased] — Próximas versões

### Próximas Fases
- Fase 1: Identity (autenticação, usuários, permissões)
- Fase 2: Settings (configurações do estabelecimento)
- Fase 3: Customers & Vehicles (clientes e veículos)
- Fase 4: Services (catálogo de serviços)
- Fase 5: Scheduling (agendamento)
- Fase 6: ServiceOrders (ordens de serviço)
- Fase 7: Employees (funcionários)
- Fase 8: Cashier (caixa)
- Fase 9: Payments (pagamentos)
- Fase 10: Inventory (estoque)
- Fase 11: Reports (relatórios)
- Fase 12: Loyalty (fidelidade)
- Fase 13: Finance (financeiro)
- Fase 14: Release (preparação para venda)

---

## Convenções de Versionamento

Versão: `MAJOR.MINOR.PATCH`

- **MAJOR**: Mudança incompatível (requer migração)
- **MINOR**: Funcionalidade nova (compatível)
- **PATCH**: Bug fix (compatível)

Exemplo: `1.2.3`

---

## Como Usar Este Arquivo

1. Sempre atualizar ao concluir uma fase
2. Descrever com clareza: "Adicionado", "Alterado", "Removido"
3. Fornecer contexto suficiente para entender mudança
4. Referenciar issues/PRs quando aplicável
5. Manter data da mudança

---

**Última atualização**: 30/07/2026
**Versão atual**: 0.1.0
