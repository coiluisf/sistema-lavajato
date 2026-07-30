# ROADMAP.md — Roteiro de Implementação

Ordem de implementação dos módulos do Sistema Lava Jato.

## Fase 0: Fundação ✅

**Status**: Concluído

**Objetivo**: Infraestrutura técnica, layout, documentação.

**Incluído**:
- [ ] Laravel 12 + Livewire + Tailwind
- [ ] Layout administrativo responsivo
- [ ] Componentes UI essenciais
- [ ] Página de demonstração
- [ ] Documentação (9 docs + ADR)
- [ ] Testes básicos
- [ ] Build frontend
- [ ] Git e versionamento

**Não incluído**: Nenhum módulo comercial.

**Duração estimada**: 1-2 dias

**Critério de aceite**:
- ✅ Aplicação executa localmente
- ✅ Frontend compila
- ✅ Layout responsivo
- ✅ Testes passam
- ✅ Sem credenciais expostas

---

## Fase 1: Identidade (Identity)

**Objetivo**: Autenticação, usuários, permissões.

**Inclui**:
- [ ] Modelo User
- [ ] Autenticação (Laravel Auth)
- [ ] Cargos (Role: admin, manager, operator, accountant)
- [ ] Permissões (Spatie/Laravel-Permission ou nativa)
- [ ] Login/Logout
- [ ] Recuperação de senha
- [ ] Perfil do usuário
- [ ] Mudança de senha
- [ ] Seed: usuário admin padrão (para testes)

**Testes**:
- [ ] Login com credenciais corretas
- [ ] Falha ao login com credenciais incorretas
- [ ] Autorização por role
- [ ] CSRF protection

**Documentação**:
- [ ] Atualizar SECURITY.md
- [ ] Documento de permissões

**Duração estimada**: 3-5 dias

---

## Fase 2: Configurações (Settings) ✅ (ATUAL)

**Status**: Concluído

**Objetivo**: Dados do estabelecimento lava-jato.

**Implementado**:
- [x] 4 models (Estabelecimento, HorarioFuncionamento, ConfiguracaoRecibo, ConfiguracaoSistema)
- [x] 4 migrations com schemas completos
- [x] Interface com 7 abas para editar:
  - [x] Dados gerais (nome, CNPJ/CPF, documentos)
  - [x] Endereço completo
  - [x] Contatos (telefone, WhatsApp, email, redes sociais)
  - [x] Horários de funcionamento (com intervalo/pausa)
  - [x] Logo e favicon (upload com preview)
  - [x] Cores personalizadas (hex color picker)
  - [x] Recibos (mensagens, termos)
  - [x] Preferências (timezone, idioma, formato)
- [x] Validação de CPF/CNPJ com algoritmo de checksum
- [x] Upload de logo (max 2MB) com limpeza de arquivo anterior
- [x] Upload de favicon (max 512KB)
- [x] Cache de configurações com TTL 3600s
- [x] EstabelecimentoService centralizado
- [x] 5 Form Requests com validação completa
- [x] Dark mode em todas as views
- [x] Integração no layout admin (logo no header)

**Testes**:
- [x] 39+ testes cobrindo validação, uploads, cache, integração
- [x] Validação de CPF/CNPJ
- [x] Logo sendo exibida
- [x] Timezone validation
- [x] File upload size limits
- [x] Color hex validation

**Duração real**: 1 dia (superado)

**Próximo**: Iniciar Fase 1 (Identity) ou Fase 3 (Customers)

---

## Fase 3: Clientes & Veículos (Customers & Vehicles)

**Objetivo**: Cadastro de clientes e seus veículos.

**Clientes**:
- [ ] Modelo Customer
- [ ] CRUD Customer
- [ ] Campos: nome, CPF/CNPJ, telefone, email, WhatsApp, endereço
- [ ] Validação de CPF
- [ ] Busca/filtro por nome
- [ ] Histórico de compras
- [ ] Status (ativo, inativo)
- [ ] Data de cadastro

**Veículos**:
- [ ] Modelo Vehicle
- [ ] Relacionamento: Customer has many Vehicles
- [ ] Campos: placa, marca, modelo, cor, ano, observações
- [ ] Validação de placa
- [ ] Histórico de serviços por veículo

**Testes**:
- [ ] Criar customer
- [ ] Validar CPF
- [ ] Adicionar veículo
- [ ] Listar veículos por customer

**Duração estimada**: 3-4 dias

---

## Fase 4: Serviços (Services)

**Objetivo**: Catálogo de serviços e preços.

**Inclui**:
- [ ] Modelo Service
- [ ] CRUD Service
- [ ] Campos: nome, descrição, preço, duração estimada, ativo
- [ ] Preços em DECIMAL(15,2)
- [ ] Categorias de serviço (opcional)
- [ ] Ativar/desativar serviço
- [ ] Histórico de preços

**Testes**:
- [ ] Criar serviço
- [ ] Validar preço (não negativo, máximo 2 casas)
- [ ] Listar serviços ativos

**Duração estimada**: 1-2 dias

---

## Fase 5: Agenda & Fila (Scheduling)

**Objetivo**: Agendar atendimentos e gerenciar fila.

**Inclui**:
- [ ] Modelo Appointment
- [ ] Calendário visual
- [ ] Fila em tempo real (Livewire)
- [ ] Status: agendado, em atendimento, cancelado, concluído
- [ ] Bloqueio de horários
- [ ] Duração de serviço
- [ ] Notificação ao cliente (futuro: SMS/WhatsApp)
- [ ] Histórico de agendamentos

**Testes**:
- [ ] Agendar horário
- [ ] Validar conflito de horário
- [ ] Mover cliente na fila

**Duração estimada**: 4-5 dias

---

## Fase 6: Ordens de Serviço (ServiceOrders)

**Objetivo**: Check-in e execução de serviços.

**Inclui**:
- [ ] Modelo ServiceOrder
- [ ] Check-in de cliente
- [ ] Seleção de veículo (listar veículos do cliente)
- [ ] Seleção de serviços
- [ ] Atribuir a funcionário
- [ ] Status: pending, in_progress, completed, cancelled
- [ ] Recibo/comprovante
- [ ] Histórico de serviços

**Testes**:
- [ ] Criar ordem
- [ ] Alterar status
- [ ] Gerar recibo

**Duração estimada**: 3-4 dias

---

## Fase 7: Funcionários & Comissões (Employees & Commissions)

**Objetivo**: Gerenciar funcionários e calcular comissões.

**Funcionários**:
- [ ] Modelo Employee
- [ ] Dados: nome, CPF, telefone, data admissão, cargo
- [ ] Relacionamento com User (login próprio)

**Comissões**:
- [ ] Modelo Commission
- [ ] % de comissão por serviço
- [ ] Cálculo automático baseado em ServiceOrder
- [ ] Relatório de ganhos (mensal, por funcionário)
- [ ] Pagamento (para futuro fase Cashier)

**Testes**:
- [ ] Criar funcionário
- [ ] Calcular comissão corretamente

**Duração estimada**: 3-4 dias

---

## Fase 8: Caixa (Cashier)

**Objetivo**: Controle de caixa diário.

**Inclui**:
- [ ] Abertura de caixa (saldo inicial)
- [ ] Movimentação (entradas, saídas)
- [ ] Fechamento (saldo final)
- [ ] Relatório diário (resumo do dia)
- [ ] Histórico de caixas (mês/ano)
- [ ] Divergências (falta/sobra)

**Testes**:
- [ ] Abrir caixa
- [ ] Registrar entrada
- [ ] Fechar caixa com saldo correto

**Duração estimada**: 2-3 dias

---

## Fase 9: Pagamentos (Payments)

**Objetivo**: Receber pagamentos e processar recibos.

**Inclui**:
- [ ] Modelo Payment
- [ ] Métodos: dinheiro, débito, crédito, Pix, cheque
- [ ] Relacionamento: ServiceOrder → Payment
- [ ] Status: pending, completed, refunded
- [ ] Recibo (nota de serviço)
- [ ] Integração com gateway (Mercado Pago, opcional)
- [ ] Estorno
- [ ] Histórico de pagamentos

**Testes**:
- [ ] Registrar pagamento
- [ ] Gerar recibo
- [ ] Estorno

**Duração estimada**: 3-4 dias

---

## Fase 10: Estoque & Compras (Inventory & Purchasing)

**Objetivo**: Controle de materiais e fornecedores.

**Estoque**:
- [ ] Modelo Product
- [ ] Quantidade, estoque mínimo, localização
- [ ] Entradas (compra, devolução)
- [ ] Saídas (uso, perda)

**Fornecedores**:
- [ ] Modelo Supplier
- [ ] Dados: nome, CNPJ, telefone, email

**Compras**:
- [ ] Modelo PurchaseOrder
- [ ] Pedidos pendentes
- [ ] Recebimento
- [ ] Histórico

**Testes**:
- [ ] Criar produto
- [ ] Registrar entrada/saída
- [ ] Alerta de estoque baixo

**Duração estimada**: 4-5 dias

---

## Fase 11: Dashboard & Relatórios (Reports)

**Objetivo**: Visualização de dados e relatórios operacionais.

**Dashboards**:
- [ ] Dashboard executivo (receita, clientes, serviços)
- [ ] Gráficos (receita por dia, serviço mais popular)
- [ ] KPIs (ticket médio, clientes novos, taxa de retorno)
- [ ] Alertas (estoque baixo, caixa descaixado)

**Relatórios**:
- [ ] Receita (período)
- [ ] Clientes (novos, ativos, inativos)
- [ ] Serviços (mais populares, receita)
- [ ] Funcionários (comissões, produtividade)
- [ ] Financeiro (caixa, entradas/saídas)

**Testes**:
- [ ] Gráfico renderiza dados corretos
- [ ] Filtro de período funciona

**Duração estimada**: 5-7 dias

---

## Fase 12: Fidelidade & Comunicação (Loyalty & Communication)

**Objetivo**: Reter clientes e comunicar.

**Fidelidade**:
- [ ] Plano de lavagens (ex: 10 lavagens por R$ 150)
- [ ] Pontos por compra
- [ ] Cupons/descontos
- [ ] Histórico de benefícios

**Comunicação**:
- [ ] Envio de SMS (futuro: Twilio)
- [ ] WhatsApp (futuro: Twilio, Evolution API)
- [ ] Email (confirmação, recibo)
- [ ] Notificações internas

**Testes**:
- [ ] Criar plano
- [ ] Aplicar desconto ao pagamento

**Duração estimada**: 4-5 dias

---

## Fase 13: Financeiro (Finance)

**Objetivo**: Contas a pagar e receber.

**Contas a Receber**:
- [ ] Faturas de clientes
- [ ] Status: pendente, pago, atrasado
- [ ] Reminder automático (futuro)

**Contas a Pagar**:
- [ ] Faturas de fornecedores
- [ ] Parcelas
- [ ] Vencimento e alerta
- [ ] Pagamento

**Relatórios**:
- [ ] Fluxo de caixa
- [ ] Contas por vencer
- [ ] Receita líquida

**Testes**:
- [ ] Registrar conta a receber
- [ ] Calcular juros (se aplicável)

**Duração estimada**: 3-4 dias

---

## Fase 14: Preparação para Venda

**Objetivo**: Preparar sistema para instalação em produção.

**Inclui**:
- [ ] Guia de instalação atualizado
- [ ] Guia de configuração para cliente
- [ ] Checklist de setup
- [ ] Backup strategy documentado
- [ ] Performance tuning
- [ ] Security audit
- [ ] Testes end-to-end
- [ ] Release notes
- [ ] Suporte inicial

**Duração estimada**: 2-3 dias

---

## Timeline Estimada

| Fase | Duração | Acumulado |
|------|---------|-----------|
| 0 - Fundação | 1-2 dias | 1-2 |
| 1 - Identity | 3-5 dias | 4-7 |
| 2 - Settings | 2-3 dias | 6-10 |
| 3 - Customers | 3-4 dias | 9-14 |
| 4 - Services | 1-2 dias | 10-16 |
| 5 - Scheduling | 4-5 dias | 14-21 |
| 6 - ServiceOrders | 3-4 dias | 17-25 |
| 7 - Employees | 3-4 dias | 20-29 |
| 8 - Cashier | 2-3 dias | 22-32 |
| 9 - Payments | 3-4 dias | 25-36 |
| 10 - Inventory | 4-5 dias | 29-41 |
| 11 - Reports | 5-7 dias | 34-48 |
| 12 - Loyalty | 4-5 dias | 38-53 |
| 13 - Finance | 3-4 dias | 41-57 |
| 14 - Vendas | 2-3 dias | 43-60 |

**Total**: 43-60 dias (6-8 semanas de desenvolvimento contínuo)

---

## Dependências Entre Fases

```
Fase 0 (Fundação)
    ↓
Fase 1 (Identity) ← precisa de usuários
    ↓
Fases 2, 3, 4 podem ser paralelas
    ├── Fase 2 (Settings)
    ├── Fase 3 (Customers)
    └── Fase 4 (Services)
        ↓
Fase 5 (Scheduling) ← precisa de Customers + Services
    ↓
Fase 6 (ServiceOrders) ← precisa de Customers + Services + Employees
    ↓
Fases 7, 8, 9 podem ser paralelas
    ├── Fase 7 (Employees)
    ├── Fase 8 (Cashier)
    └── Fase 9 (Payments) ← precisa de ServiceOrders
        ↓
Fase 10 (Inventory)
    ↓
Fase 11 (Reports)
    ↓
Fases 12, 13 podem ser paralelas
    ├── Fase 12 (Loyalty)
    └── Fase 13 (Finance)
        ↓
Fase 14 (Vendas)
```

---

## Prioridades

### P0 (MVP - Mínimo Viável)
- Fase 0: Fundação
- Fase 1: Identity
- Fase 3: Customers
- Fase 5: Scheduling
- Fase 6: ServiceOrders
- Fase 9: Payments (caixa básico)

**Com isso**: Sistema consegue agendar, executar serviço e receber.

### P1 (Essencial)
- Fase 2: Settings
- Fase 4: Services
- Fase 8: Cashier
- Fase 11: Reports

### P2 (Nice to have)
- Fase 7: Employees
- Fase 10: Inventory
- Fase 12: Loyalty
- Fase 13: Finance

---

**Última atualização**: 30/07/2026
**Versão**: 0.2.0

Fase atual: 2 (Configurações) ✅ CONCLUÍDO
Próximo passo: Iniciar Fase 1 (Identity) OU Fase 3 (Customers)
