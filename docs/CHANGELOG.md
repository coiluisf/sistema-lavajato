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

## [0.2.0] — 30/07/2026

### Adicionado (Fase 2 — Configurações do Estabelecimento)

#### Models & Database
- [x] Model `Estabelecimento` com todos os campos de identificação, endereço e contato
- [x] Model `HorarioFuncionamento` com suporte a múltiplos períodos por dia
- [x] Model `ConfiguracaoRecibo` para customização de recibos
- [x] Model `ConfiguracaoSistema` para preferências globais
- [x] 4 migrations com schemas completos e índices
- [x] Unique constraint em `estabelecimentos.chave` (garante único principal)
- [x] Casting automático de tipos (boolean, date, time)

#### Controllers & Requests
- [x] `SettingsController` com 8 ações (index, update*, delete*)
- [x] 5 Form Requests com validação completa
  - `UpdateEstabelecimentoRequest` (normalização de documento/CEP/telefone)
  - `UpdateHorariosRequest` (array de horários, validação condicional)
  - `UpdateAparenciaRequest` (upload de arquivos, validação de hex)
  - `UpdateRecibosRequest` (múltiplos campos de texto)
  - `UpdateConfiguracaoRequest` (enum e timezone validation)

#### Services & Helpers
- [x] `EstabelecimentoService` (singleton, cache 3600s, invalidação manual)
- [x] `Validators` helper com CPF/CNPJ, normalização de documentos

#### Views & Routes
- [x] 7 abas na página `/configuracoes` (dados-gerais, endereço, contatos, horários, aparência, recibos, preferências)
- [x] Upload de logo (max 2MB, png/jpg/jpeg/webp) com preview
- [x] Upload de favicon (max 512KB) com preview
- [x] Color picker com validação de hex (#XXXXXX)
- [x] Configuração de horários com intervalo/pausa
- [x] 8 rotas RESTful com middleware `auth`
- [x] Suporte a dark mode em todas as views

#### Testing
- [x] Suite de 39+ testes cobrindo:
  - Access control (autenticação)
  - Validação de todos os campos
  - Upload de arquivos (logo, favicon)
  - CPF/CNPJ validation
  - Timezone e enum validation
  - Cache invalidation
  - Integration tests
  - Factories para modelos

#### Layout & Integration
- [x] Logo do estabelecimento no header do admin
- [x] Nome do estabelecimento no sidebar
- [x] Link para Configurações no menu principal
- [x] Cache automático com TTL configurável

### Alterado

- [x] `resources/views/layouts/app.blade.php` — Adicionado logo e nome do estabelecimento
- [x] `routes/web.php` — Rotas de configurações adicionadas

### Tecnologias Utilizadas

- **Backend**: Laravel 12, Eloquent ORM, Form Requests
- **Banco**: MySQL, migrations com índices
- **Frontend**: Blade, Tailwind CSS, Alpine.js (para abas)
- **Testing**: Pest with RefreshDatabase
- **Validação**: Laravel validation rules + custom validators

### Notas Importantes

- Sistema mono-tenant: um único estabelecimento por instalação
- Cache gerenciável manualmente: `EstabelecimentoService::invalidarCache()`
- Uploads gerenciados em `storage/app/public/establishment/`
- Padrões de negócio implementados na service layer
- Todas as views com suporte a dark mode
- Normalização automática de dados de entrada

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
**Versão atual**: 0.2.0
