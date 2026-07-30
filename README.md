# Sistema Lava Jato

Sistema web de gestão integrada para lava-jatos (car wash) comerciais.

**Versão**: 0.1.0 (Fundação)
**Status**: Em desenvolvimento

## ⚡ O que é

Sistema Lava Jato é uma solução completa para gerenciar:
- Clientes e veículos
- Agendamento de serviços
- Ordens de serviço e caixa
- Funcionários e comissões
- Estoque e compras
- Relatórios e análises
- Fidelidade e comunicação

### Modelo de Distribuição

- **Não é SaaS**: Cada cliente tem sua própria instalação
- **Não é multi-tenant**: Banco de dados isolado por cliente
- **Instalação única**: Um domínio, um banco, dados exclusivos
- **Código reutilizável**: Mesmo repositório para todos os clientes

Ver `docs/DISTRIBUTION.md` para mais detalhes.

## 🛠 Stack Técnico

- **Backend**: Laravel 12, PHP 8.2+
- **Frontend**: Livewire, Tailwind CSS, Alpine.js
- **Build**: Vite, npm
- **Banco**: MySQL 5.7+
- **Testes**: Pest
- **Formatação**: Laravel Pint

## 📋 Fase Atual (Fundação)

✅ **Concluído**:
- [x] Projeto Laravel configurado
- [x] Livewire e Tailwind integrados
- [x] Layout administrativo responsivo
- [x] Componentes UI básicos
- [x] Documentação completa
- [x] Testes básicos

⚠️ **Próximo**: Autenticação e usuários (Fase 1)

Ver `docs/ROADMAP.md` para roadmap completo.

## 🚀 Setup Local

### Requisitos
- PHP 8.2+
- Composer 2.2+
- Node.js 18+
- MySQL 5.7+

### Instalação

```bash
# 1. Clonar repositório
git clone https://github.com/seu-usuario/sistema-lavajato.git
cd sistema-lavajato

# 2. Instalar dependências PHP
composer install

# 3. Instalar dependências Node
npm install

# 4. Configurar ambiente
cp .env.example .env

# 5. Gerar chave
php artisan key:generate

# 6. Criar banco (se não existir)
# Criar banco MySQL manualmente, depois:
php artisan migrate

# 7. Build frontend
npm run build

# 8. Iniciar servidor
php artisan serve
# Acesso: http://localhost:8000
```

### Desenvolvimento

Durante desenvolvimento, usar:

```bash
# Terminal 1: Watch do frontend
npm run dev

# Terminal 2: Servidor Laravel
php artisan serve

# Terminal 3: Testes (opcional)
php artisan test --watch
```

## ✅ Testes

```bash
# Rodar todos os testes
php artisan test

# Testes com coverage
php artisan test --coverage

# Watch mode (re-run ao salvar)
php artisan test --watch
```

## 📝 Formatação

```bash
# Verificar estilo
./vendor/bin/pint --test

# Corrigir estilo
./vendor/bin/pint
```

## 📚 Documentação

- `docs/PROJECT_SPEC.md` — Especificação completa
- `docs/ARCHITECTURE.md` — Arquitetura técnica
- `docs/DATABASE.md` — Convenções de banco
- `docs/ROADMAP.md` — Roteiro de implementação
- `docs/DEPLOYMENT.md` — Publicação em produção
- `docs/DISTRIBUTION.md` — Instalação para novos clientes
- `CLAUDE.md` — Orientações para Claude Code

## 🔐 Segurança

- Autenticação: Laravel Auth (Fase 1)
- Autorização: Policies e Roles (Fase 1)
- Proteção CSRF: Automática
- XSS Prevention: Blade auto-escaping
- SQL Injection: Eloquent ORM

Ver `docs/SECURITY.md` para mais detalhes.

## 📦 Deployment

Compatível com:
- Hostinger shared hosting
- Servidores Linux com PHP 8.2+
- MySQL 5.7+

Ver `docs/DEPLOYMENT.md` para instruções.

## 🗺 Roadmap

1. **Fase 0**: Fundação (ATUAL)
2. **Fase 1**: Autenticação e usuários
3. **Fase 2**: Configurações do estabelecimento
4. **Fase 3**: Clientes e veículos
5. **Fase 4**: Catálogo de serviços
6. **Fase 5**: Agendamento
7. **Fase 6**: Ordens de serviço
8. **Fase 7**: Funcionários e comissões
9. **Fase 8**: Caixa
10. **Fase 9**: Pagamentos
11. **Fase 10**: Estoque e compras
12. **Fase 11**: Dashboard e relatórios
13. **Fase 12**: Fidelidade
14. **Fase 13**: Financeiro
15. **Fase 14**: Preparação para venda

Ver `docs/ROADMAP.md` para detalhes de cada fase.

## 🤝 Contribuindo

1. Ler `CLAUDE.md` para orientações
2. Ler docs do módulo que vai trabalhar
3. Criar branch: `git checkout -b feature/descricao`
4. Fazer alterações
5. Testes: `php artisan test`
6. Formatação: `./vendor/bin/pint`
7. Commit: `git commit -m "descrição"`
8. Push: `git push origin feature/descricao`

## 📄 Licença

Proprietário. Código reutilizável para múltiplas instalações de clientes.

## 📞 Suporte

Para dúvidas sobre o código:
- Ler `docs/` apropriada
- Consultar `CLAUDE.md`

---

**Última atualização**: 30/07/2026  
**Versão**: 0.1.0  
**Status**: Fundação concluída, pronto para Fase 1

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
