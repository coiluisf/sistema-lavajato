# PROJECT_SPEC.md — Especificação do Sistema Lava Jato

## 1. Visão Geral

**Sistema Lava Jato** é um software de gestão integrada para lava-jatos (car wash) comerciais.

### Objetivo
Fornecer uma solução completa para:
- Gerenciar clientes e seus veículos
- Agendar e executar serviços de lavagem
- Controlar caixa, pagamentos e recibos
- Gerenciar inventário e fornecedores
- Acompanhar funcionários e comissões
- Manter histórico de serviços por cliente
- Emitir relatórios operacionais

### Modelo de Distribuição
- **Não é SaaS** (sem assinatura ou cobrança recorrente)
- **Não é multi-tenant** (um banco de dados por cliente)
- **Instalação independente** para cada lava-jato
- **Código-base único** reutilizável, dados isolados
- Cada cliente:
  - Tem seu próprio domínio/subdomínio
  - Tem seu próprio banco de dados
  - Tem seus próprios usuários e permissões
  - Tem seus próprios arquivos (recibos, recibos, fotos)
  - Não compartilha dados com outros clientes

### Público-Alvo
- Proprietários e gerentes de lava-jatos
- Operadores e atendentes
- Proprietários que querem controlar números e fluxo

### Problemas Resolvidos
1. Falta de organização de agenda
2. Perda de histórico de clientes
3. Dificuldade em controlar caixa
4. Impossibilidade de rastrear comissões
5. Falta de dados para tomada de decisão

---

## 2. Módulos Planejados

Será implementado em 14 fases:

### Fase 1 — Fundação (ATUAL)
- Infraestrutura técnica
- Layout administrativo
- Componentes UI
- Documentação
- **Status**: Em progresso

### Fase 2 — Identity
- Autenticação
- Usuários
- Cargos e permissões
- Perfiles de acesso

### Fase 3 — Settings
- Dados do estabelecimento
- Configurações gerais
- Preferências visuais

### Fase 4 — Customers & Vehicles
- Cadastro de clientes
- Cadastro de veículos
- Histórico por cliente

### Fase 5 — Services
- Catálogo de serviços
- Preços
- Descrições

### Fase 6 — Scheduling
- Agenda de atendimentos
- Fila visual
- Bloqueio de horários

### Fase 7 — ServiceOrders
- Check-in de clientes
- Ordens de serviço
- Registro de quem atendeu
- Status de execução

### Fase 8 — Employees & Commissions
- Cadastro de funcionários
- Comissões por serviço
- Histórico de ganhos

### Fase 9 — Cashier
- Abertura e fechamento de caixa
- Movimentação
- Relatório diário

### Fase 10 — Payments
- Recebimentos
- Estornos
- Métodos de pagamento
- Integração com gateways

### Fase 11 — Inventory & Purchasing
- Controle de estoque
- Fornecedores
- Compras e pedidos

### Fase 12 — Reports & Analytics
- Relatórios de receita
- Relatórios de clientes
- Análise de comissões
- Dashboards

### Fase 13 — Communication & Loyalty
- Fidelidade
- Planos de lavagem
- Notificações
- WhatsApp (opcional)

### Fase 14 — Finance
- Contas a pagar
- Contas a receber
- Livro de entradas e saídas

---

## 3. Escopo da Fase 1 (Fundação)

✅ **Incluído**:
- Projeto Laravel 12 funcional
- Livewire, Tailwind, Vite configurados
- Layout administrativo responsivo
- Componentes UI essenciais
- Página de demonstração da fundação
- Configurações básicas (locale, timezone, moeda)
- Documentação completa
- Testes básicos
- Estrutura modular preparada

❌ **Excluído**:
- Autenticação
- Usuários
- Banco de dados de negócios
- Clientes, veículos, serviços
- Agenda, caixa, pagamentos
- Qualquer funcionalidade comercial
- APIs de terceiros
- Instalador automático
- Licenciamento

---

## 4. Escopo Geral do Sistema (Não incluído nesta fase)

### Funcionalidades Planejadas
- Gestão completa de clientes
- Agendamento e fila
- Ordens de serviço
- Controle de funcionários e comissões
- Caixa integrado
- Múltiplos métodos de pagamento
- Controle de estoque
- Compras e fornecedores
- Relatórios operacionais
- Fidelidade e retenção
- Comunicação com cliente
- Financeiro (contas a pagar/receber)

### O Que NÃO Faz
- Não gerencia múltiplos lava-jatos em uma instalação
- Não oferece planos ou assinaturas
- Não integra com sistemas SaaS de gestão
- Não funciona com multi-tenancy nativa
- Não é responsável por backup automático (cliente configurar)
- Não oferece suporte automático (manual ou terceirizado)
- Não gera notas fiscais (apenas recibos)

---

## 5. Tecnologia

### Stack Obrigatória
- **Backend**: Laravel 12, PHP 8.2+
- **Frontend**: Livewire, Tailwind CSS, Alpine.js (mínimo)
- **Build**: Vite
- **Banco**: MySQL 5.7+
- **Testes**: Pest (PHPUnit alternativa)
- **Formatação**: Laravel Pint (PSR-12)

### Hospedagem Alvo
- Hostinger shared hosting
- PHP 8.2+
- MySQL
- Sem Docker obrigatório
- Sem Redis obrigatório
- Sem WebSockets obrigatório

### O Que Evitar
- Microserviços
- Event sourcing
- CQRS completo
- Arquitetura distribuída
- Filas externas obrigatórias
- Docker em produção
- Redis essencial
- WebSockets permanentes

---

## 6. Convenções

### Linguagem & Localização
- **Interface**: Português do Brasil
- **Locale**: `pt_BR`
- **Timezone**: `America/Sao_Paulo`
- **Moeda**: Real (BRL)
- **Datas**: Padrão brasileiro (dd/mm/yyyy)
- **Dinheiro**: Inteiros em centavos ou DECIMAL com precisão

### Código
- **PSR-12** para PHP
- **Blade** para templates
- **snake_case** para banco de dados
- **camelCase** para variáveis JavaScript
- Tipagem forte quando possível
- Transações em operações compostas

### Banco de Dados
- Chaves estrangeiras
- Índices apropriados
- Timestamps (created_at, updated_at)
- Soft deletes quando justificados
- Auditoria para operações sensíveis

---

## 7. Instalação Inicial

Cada cliente receberá:

1. Cópia do código-base
2. Banco de dados vazio (estrutura via migrations)
3. Arquivo `.env` com credenciais únicas
4. Domínio configurado apontando para `public/`
5. SSL/TLS (obrigatório)

Dados do cliente:
- Nome do estabelecimento
- CNPJ/CPF
- Telefone e WhatsApp
- Endereço
- Logotipo (em Settings, não no código)
- Horários de funcionamento
- Preferências

Nenhum desses dados vem hardcoded.

---

## 8. Roadmap Detalhado

Ver `docs/ROADMAP.md` para datas e dependências de implementação.

---

## 9. Decisões Arquitetônicas

### Por que monólito modular e não microserviços?
- Lava-jato é um domínio simples e unitário
- Hostinger não suporta facilmente múltiplos serviços
- Complexidade desnecessária para escala esperada
- Manutenção mais simples com código único

### Por que não multi-tenancy nativa?
- Cada cliente é independente
- Isolamento de dados total é mais seguro
- Simplifica backup e recuperação
- Cada cliente tem suporte separado

### Por que Livewire?
- Real-time sem WebSockets complexos
- Componentes reutilizáveis
- Blade templates (não aprende novo template engine)
- Validação integrada
- Compatível com Hostinger

---

## 10. Critérios de Sucesso

Uma instalação bem-sucedida:
- ✅ Executa localmente
- ✅ Compila frontend sem erros
- ✅ Layout responsivo em mobile/tablet/desktop
- ✅ Autenticação funcionando
- ✅ Primeiro usuário criado
- ✅ Dados do estabelecimento salvos
- ✅ Sem segredos expostos
- ✅ Sem multi-tenancy
- ✅ Documentação atualizada
- ✅ Testes passando

---

**Última atualização**: 30/07/2026
**Versão**: 0.1.0
