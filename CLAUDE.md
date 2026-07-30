# CLAUDE.md — Orientações para Claude Code

Este arquivo orienta o Claude Code em sessões futuras sobre o projeto **Sistema Lava Jato**.

## 📋 Informações do Projeto

- **Nome**: Sistema Lava Jato (provisório)
- **Tipo**: Monólito modular Laravel
- **Instalação**: Independente, um cliente por instalação
- **Stack**: Laravel 12, Livewire, Tailwind CSS, MySQL
- **Hospedagem**: Compatível com Hostinger (sem Docker obrigatório)

## 🎯 Princípios Fundamentais

### Instalação Única
- **Cada cliente tem sua própria instalação**, domínio e banco de dados
- Não é SaaS, não é multi-tenancy
- Não existe `empresa_id`, `tenant_id` ou isolamento entre clientes
- Código-base único reutilizável; dados isolados por instalação

### Estrutura Modular
- 17 módulos planejados (Identity, Customers, Vehicles, Services, etc)
- Módulos serão implementados gradualmente
- Sem abstrações prematuras
- Regras de negócio na aplicação, não nas views

## ⚙️ Convenções Obrigatórias

- **Idioma**: Português do Brasil
- **Locale**: `pt_BR`
- **Timezone**: `America/Sao_Paulo`
- **Moeda**: BRL (centavos inteiros, sem float)
- **Banco**: snake_case, chaves estrangeiras, índices
- **Código**: PSR-12, tipagem quando aplicável
- **Testes**: Pest, cobertura básica por módulo

## 🚫 O Que NÃO Fazer

- ❌ Adicionar `empresa_id` ou `tenant_id`
- ❌ Criar multi-tenancy
- ❌ Implementar SaaS, assinaturas ou planos
- ❌ Colocar regra de negócio em Blade
- ❌ Usar float/double para dinheiro
- ❌ Expor segredos (.env, senhas, tokens)
- ❌ Instalar dependências sem justificar
- ❌ Criar classes ou métodos vazios
- ❌ Deixar código morto ou TODOs vagos
- ❌ Personalizar código para cliente específico
- ❌ Implementar funcionalidades comerciais antecipadamente

## ✅ Boas Práticas Esperadas

1. **Ler documentação antes de alterar código**
2. **Trabalhar em um módulo por vez**
3. **Testes para cada funcionalidade**
4. **Transações em operações compostas**
5. **Auditoria para operações sensíveis**
6. **Usar configurações para dados específicos do estabelecimento**
7. **Criar migrations para alterações no banco**
8. **Executar testes e validações antes de concluir**
9. **Atualizar CHANGELOG.md e docs**
10. **Preservar compatibilidade com Hostinger**

## 📁 Estrutura de Diretórios

```
app/
├── Domain/
│   └── Shared/
├── Http/
├── Livewire/
├── Models/
├── Policies/
├── Providers/
├── Services/
└── Support/

resources/
├── css/
├── js/
└── views/
    ├── components/
    ├── layouts/
    └── pages/

tests/
├── Feature/
└── Unit/

docs/
├── decisions/
└── (documentação)
```

## 🔄 Fluxo de Trabalho

1. Ler especificação do módulo em `docs/PROJECT_SPEC.md`
2. Revisar `docs/ROADMAP.md` para ordem
3. Consultar `docs/ARCHITECTURE.md` para padrões
4. Criar migrations em `database/migrations`
5. Implementar Models e Services
6. Criar Controllers e Livewire components
7. Adicionar testes em `tests/`
8. Validar com `composer validate`, `php artisan test`, `./vendor/bin/pint`
9. Atualizar `docs/CHANGELOG.md`
10. Commitar e fazer push para branch designada

## 📞 Módulos Planejados

1. **Identity**: Autenticação, usuários, permissões
2. **Customers**: Clientes
3. **Vehicles**: Veículos
4. **Services**: Catálogo e preços
5. **Scheduling**: Agenda e fila
6. **ServiceOrders**: Check-in e ordens
7. **Employees**: Funcionários
8. **Commissions**: Comissões
9. **Cashier**: Caixa
10. **Payments**: Pagamentos
11. **Inventory**: Estoque
12. **Purchasing**: Fornecedores e compras
13. **Finance**: Contas a pagar/receber
14. **Loyalty**: Fidelidade
15. **Communication**: Mensagens
16. **Reports**: Relatórios
17. **Settings**: Configurações do estabelecimento
18. **Shared**: Recursos compartilhados

Leia `docs/ROADMAP.md` para ordem de implementação.

## 🧪 Comandos Úteis

```bash
# Testes
php artisan test

# Formatação
./vendor/bin/pint

# Validação
composer validate
php artisan route:list

# Build frontend
npm run build
npm run dev
```

## 📖 Documentação Principal

- `README.md` — Instruções de setup
- `docs/PROJECT_SPEC.md` — Especificação do projeto
- `docs/ARCHITECTURE.md` — Arquitetura técnica
- `docs/DATABASE.md` — Convenções de banco
- `docs/BUSINESS_RULES.md` — Regras de negócio
- `docs/ROADMAP.md` — Ordem de implementação
- `docs/TESTING.md` — Estratégia de testes
- `docs/SECURITY.md` — Segurança
- `docs/DEPLOYMENT.md` — Publicação
- `docs/DISTRIBUTION.md` — Instalação para novos clientes
- `docs/CHANGELOG.md` — Histórico de mudanças
- `docs/decisions/` — Decisões arquitetônicas

## 🚀 Antes de Terminar

Sempre executar:

```bash
php artisan test
./vendor/bin/pint --test
composer validate
npm run build
php artisan route:list
```

E verificar:
- ✅ Sem erros em testes
- ✅ Sem erros de formatação
- ✅ Sem segredos expostos
- ✅ Sem multi-tenancy
- ✅ Sem `empresa_id`
- ✅ Sem funcionalidades comerciais não-planejadas

## 💬 Perguntas Frequentes

**P: Posso criar um tenant_id?**
R: Não. O sistema é uma instalação por cliente.

**P: Preciso de empresa_id?**
R: Não. Não há múltiplas empresas neste banco.

**P: Como mudo o nome do sistema?**
R: Use `config/app.php` e configure no `.env`.

**P: Como faço backup por cliente?**
R: Cada cliente tem seu próprio banco. Backup é do banco inteiro.

**P: Posso usar Redis?**
R: Apenas se não for obrigatório. Hostinger pode não oferecer.

---

**Última atualização**: 30/07/2026
**Versão da Fundação**: 0.1.0
