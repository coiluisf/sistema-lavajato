# DISTRIBUTION.md — Instalação para Novo Cliente

Este documento explica como preparar uma instalação independente do Sistema Lava Jato para um novo cliente.

## 1. Preparação da Instalação

### 1.1 Clonar Código-Base

```bash
# Em seu servidor ou máquina local
git clone https://github.com/seu-usuario/sistema-lavajato.git lavajatoXXX
cd lavajatoXXX
```

Substitua `XXXX` pelo identificador único do cliente (ex: `lavajatoalpha`, `lavajatobeta`).

### 1.2 Estrutura do Cliente

Cada cliente terá:

```
/home/clientes/lavajatoXXX/
├── .env                  (credenciais do cliente)
├── .env.example          (template)
├── public/               (webroot)
├── app/                  (código)
├── database/
│   └── migrations/       (estrutura do banco)
└── storage/
    └── app/              (recibos, fotos, arquivos)
```

---

## 2. Configuração do Banco de Dados

### 2.1 Criar Banco de Dados

```sql
CREATE DATABASE lavajatoXXX_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'lavajatoXXX_user'@'localhost' IDENTIFIED BY 'senha-segura-aqui';
GRANT ALL PRIVILEGES ON lavajatoXXX_db.* TO 'lavajatoXXX_user'@'localhost';
FLUSH PRIVILEGES;
```

**Importante**: Use senhas fortes. Gere com:
```bash
openssl rand -base64 32
```

### 2.2 Configurar Conexão no `.env`

```bash
cp .env.example .env
```

Edite `.env`:

```env
APP_NAME="Lava Jato XXXX"
APP_URL=https://sistema.lavajatoXXX.com.br

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=lavajatoXXX_db
DB_USERNAME=lavajatoXXX_user
DB_PASSWORD=senha-segura-aqui

# Locale e Timezone (não mudar)
APP_LOCALE=pt_BR
APP_TIMEZONE=America/Sao_Paulo

# Segurança
APP_DEBUG=false
APP_KEY=base64:... (gerado com artisan key:generate)

# Mail (configurar depois)
MAIL_MAILER=log
```

### 2.3 Gerar Chave de Aplicação

```bash
php artisan key:generate
```

---

## 3. Setup Inicial

### 3.1 Instalar Dependências

```bash
COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev
npm install
```

### 3.2 Executar Migrations

```bash
php artisan migrate --force
```

Isso criará todas as tabelas necessárias do banco.

### 3.3 Compilar Frontend

```bash
npm run build
```

---

## 4. Configuração do Servidor

### 4.1 Webroot (Hostinger/Nginx)

Apontar `public_html` ou document root para `public/` da aplicação.

```
/home/clientes/lavajatoXXX/public/
```

### 4.2 Permissões

```bash
chown -R www-data:www-data /home/clientes/lavajatoXXX/
chmod -R 775 /home/clientes/lavajatoXXX/storage/
chmod -R 775 /home/clientes/lavajatoXXX/bootstrap/cache/
```

### 4.3 SSL/TLS

Configurar certificado (Let's Encrypt obrigatório):

```bash
certbot certonly --webroot -w /home/clientes/lavajatoXXX/public/ -d sistema.lavajatoXXX.com.br
```

### 4.4 Variáveis do Servidor

Em Hostinger ou via cPanel, configurar:

- `PHP_VERSION`: 8.2+
- Extensões: `mbstring`, `openssl`, `mysql`, `curl`, `gd`

---

## 5. Dados do Estabelecimento

⚠️ **NÃO personalizar o código para o cliente.**

Dados como nome, CNPJ, logo, vão em:

### 5.1 Variáveis de Ambiente

Adicionar ao `.env`:

```env
ESTABLISHMENT_NAME="Lava Jato XXXX"
ESTABLISHMENT_CNPJ="00.000.000/0000-00"
ESTABLISHMENT_PHONE="+55 11 98765-4321"
ESTABLISHMENT_EMAIL="contato@lavajatoXXX.com.br"
ESTABLISHMENT_ADDRESS="Rua Exemplo, 123, São Paulo - SP"
```

### 5.2 Banco de Dados (Settings)

Quando módulo `Settings` for implementado, dados adicionais vão em tabela:

```sql
-- Futuro (fase de Settings)
CREATE TABLE establishment_settings (
    id BIGINT PRIMARY KEY,
    name VARCHAR(255),
    logo_path VARCHAR(255),
    primary_color VARCHAR(7),
    secondary_color VARCHAR(7),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

---

## 6. Primeiro Usuário (Admin)

Quando autenticação for implementada (Fase 2), usar comando:

```bash
php artisan user:create --name="Gerente" --email="gerente@lavajatoXXX.com.br" --admin
```

Por agora, apenas a página de fundação é acessível.

---

## 7. Estrutura de Versões

Manter registro de qual versão está instalada:

```bash
# .env
SYSTEM_VERSION=0.1.0
SYSTEM_INSTALLED_AT=2026-07-30
```

Ou em arquivo:

```bash
echo "0.1.0" > public/VERSION
```

Assim clientes sabem que versão possuem.

---

## 8. Atualizações Futuras

Quando houver updates (Fase 2+):

```bash
# 1. Backup do banco (cliente responsável)
mysqldump lavajatoXXX_db > backup-$(date +%Y%m%d).sql

# 2. Atualizar código
git fetch origin
git checkout v0.2.0  # tag de release

# 3. Atualizar dependências
COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev
npm install
npm run build

# 4. Executar migrations
php artisan migrate --force

# 5. Clear cache
php artisan cache:clear
php artisan view:clear
```

Se algo falhar, reverter do backup:

```bash
mysql lavajatoXXX_db < backup-YYYYMMDD.sql
git checkout v0.1.0
COMPOSER_ALLOW_SUPERUSER=1 composer install
npm run build
```

---

## 9. Backup Regular

Cliente responsável, mas documentar:

```bash
# Backup diário
0 2 * * * mysqldump lavajatoXXX_db | gzip > /backup/lavajatoXXX-$(date +\%Y\%m\%d).sql.gz

# Backup de arquivos
0 3 * * * tar -czf /backup/lavajatoXXX-files-$(date +\%Y\%m\%d).tar.gz /home/clientes/lavajatoXXX/storage/
```

---

## 10. Monitoramento

Verificar logs regularmente:

```bash
tail -f storage/logs/laravel.log
```

---

## 11. Checklist de Instalação

- [ ] Banco criado e conectado
- [ ] `.env` configurado corretamente
- [ ] `php artisan key:generate` executado
- [ ] Migrations rodadas (`php artisan migrate`)
- [ ] Frontend compilado (`npm run build`)
- [ ] Permissões corretas (storage, bootstrap)
- [ ] SSL/TLS configurado
- [ ] Webroot apontando para `public/`
- [ ] Página inicial carrega sem erros
- [ ] Logs sem avisos críticos
- [ ] Backup estratégia configurada

---

## 12. Suporte

Se houver problemas:

1. Verificar logs: `storage/logs/laravel.log`
2. Verificar permissões de arquivo
3. Verificar conexão MySQL
4. Verificar PHP version (`php -v` deve ser 8.2+)
5. Executar: `php artisan about`

Não customizar código. Tudo deve vir de configuração (`.env`, banco).

---

## 13. Documentação do Cliente

Entregar ao cliente:

1. **Guia de Acesso**: Como usar o sistema
2. **Guia de Configuração**: Como alterar dados via Settings
3. **Backup Manual**: Como fazer backup (se desejar)
4. **Contato de Suporte**: Seu email/telefone

---

**Última atualização**: 30/07/2026
**Versão**: 0.1.0

Próximo passo: Implementar autenticação (Fase 2).
