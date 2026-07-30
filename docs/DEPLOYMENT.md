# DEPLOYMENT.md — Publicação em Produção

## 1. Requisitos Hostinger/Shared Hosting

- PHP 8.2+ (verificar em painel)
- MySQL 5.7+
- Acesso via FTP/SFTP ou cPanel File Manager
- Possibilidade de rodar `composer` e `php artisan`
- SSL/TLS (Let's Encrypt gratuito)

## 2. Preparação no Servidor

### 2.1 Clonar Repositório

Via SSH/Terminal no Hostinger:

```bash
cd /home/seu_usuario/public_html
git clone https://github.com/seu-usuario/sistema-lavajato.git .
```

Ou fazer upload via FTP.

### 2.2 Instalar Dependências

```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
```

### 2.3 Configurar .env

```bash
cp .env.example .env

# Editar com informações do cliente
nano .env
```

Conteúdo mínimo:

```env
APP_NAME="Lava Jato XXXX"
APP_URL=https://sistema.lavajatoXXX.com.br
APP_KEY=base64:... (gerar com php artisan key:generate)
DB_HOST=localhost
DB_DATABASE=lavajatoXXX_db
DB_USERNAME=lavajatoXXX_user
DB_PASSWORD=senha-segura
APP_DEBUG=false
MAIL_MAILER=log
```

### 2.4 Gerar Chave

```bash
php artisan key:generate
```

### 2.5 Permissões

```bash
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

## 3. Banco de Dados

### 3.1 Criar Banco via cPanel

1. Ir para MySQL Databases
2. Criar novo banco: `lavajatoXXX_db`
3. Criar usuário: `lavajatoXXX_user`
4. Atribuir privilégios ao banco

Ou via SSH:

```bash
mysql -u root -p
CREATE DATABASE lavajatoXXX_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'lavajatoXXX_user'@'localhost' IDENTIFIED BY 'senha';
GRANT ALL PRIVILEGES ON lavajatoXXX_db.* TO 'lavajatoXXX_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 3.2 Rodar Migrations

```bash
php artisan migrate --force
```

## 4. Configurar Webroot

### Opção A: Apontador de Domínio (Recomendado)

1. No cPanel, ir para "Addon Domains"
2. Adicionar novo domínio
3. Apontar para `/public/` da aplicação

```
/home/seu_usuario/public_html/sistema-lavajatoXXX/public/
```

### Opção B: .htaccess (Se apontador não funcionar)

Criar `/home/seu_usuario/public_html/.htaccess`:

```htaccess
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_URI} !^/sistema-lavajatoXXX/public/
    RewriteRule ^(.*)$ /sistema-lavajatoXXX/public/$1 [L]
</IfModule>
```

## 5. SSL/TLS

### Via cPanel

1. Ir para "SSL/TLS"
2. "Auto-Configure" com Let's Encrypt
3. Selecionar domínio

Ou comando:

```bash
/usr/local/cpanel/scripts/install_lets_encrypt_ssl_certificate
```

## 6. Variáveis do Servidor

No cPanel, ir para "PHP Configuration" ou `.htaccess`:

```htaccess
AddType application/x-httpd-php82 .php
```

Extensões necessárias (ativar em cPanel):
- `php-curl`
- `php-gd`
- `php-mbstring`
- `php-mysql`
- `php-openssl`

## 7. Cron Jobs

Para futuras filas ou tarefas agendadas:

```bash
# No cPanel: Cron Jobs
* * * * * cd /home/seu_usuario/public_html && php artisan schedule:run >> /dev/null 2>&1
```

## 8. Armazenamento (Storage Link)

```bash
php artisan storage:link
```

Cria symlink: `public/storage` → `storage/app/public`

## 9. Cache & Otimização

```bash
# Configuração em produção
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Compilar autoloader
composer dump-autoload --optimize
```

## 10. Verificação Final

Checklist antes de considerar pronto:

- [ ] Página inicial carrega
- [ ] Banco conectado (sem erro "connection refused")
- [ ] Assets carregam (CSS, JS)
- [ ] Sem avisos de erro em `storage/logs/laravel.log`
- [ ] HTTPS funciona
- [ ] `.env` não é público (verificar acesso a `/.env`)
- [ ] Storage é privado (não acessível via web)

```bash
# Verificar logs
tail -20 storage/logs/laravel.log

# Testar conexão
php artisan tinker
>>> DB::connection()->getPdo();
```

## 11. Backup Regular

Cliente responsável, mas sugerir:

```bash
# Script backup (salvar em cron)
#!/bin/bash
BACKUP_DIR="/home/seu_usuario/backups"
DB="lavajatoXXX_db"
USER="lavajatoXXX_user"
PASS="senha"
DATE=$(date +%Y%m%d_%H%M%S)

mysqldump -u $USER -p$PASS $DB | gzip > $BACKUP_DIR/db_$DATE.sql.gz
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /home/seu_usuario/public_html/

# Rodar diariamente
0 2 * * * /home/seu_usuario/backup.sh
```

## 12. Monitoramento

### Logs

```bash
tail -f storage/logs/laravel.log
```

### Status da Aplicação

```bash
php artisan about
```

### Performance

Monitorar:
- Taxa de erro (erros por dia)
- Tempo de resposta
- Uso de CPU/disco

## 13. Atualizações Futuras

```bash
# 1. Backup
mysqldump lavajatoXXX_db | gzip > backup-$(date +%Y%m%d).sql.gz

# 2. Atualizar código
git fetch origin
git checkout v0.2.0

# 3. Instalar dependências
composer install --no-dev --optimize-autoloader
npm install && npm run build

# 4. Migrations
php artisan migrate --force

# 5. Cache
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 6. Restart (reiniciar PHP)
php-cgi -b 127.0.0.1:9000 (se usar PHP-FPM)
```

## 14. Rollback (Se Erro)

```bash
# Reverter banco
mysql lavajatoXXX_db < backup-YYYYMMDD.sql.gz

# Reverter código
git checkout v0.1.0

# Reinstalar
composer install --no-dev
npm run build

# Cache
php artisan config:cache
php artisan view:cache
```

## 15. Troubleshooting

| Erro | Solução |
|------|---------|
| "connection refused" | Verificar credenciais .env e se MySQL está rodando |
| "permission denied" | Rodar `chmod 775 storage bootstrap/cache` |
| "500 Internal Server Error" | Ver `storage/logs/laravel.log` |
| "File not found" | Verificar se webroot aponta para `public/` |
| "CSS/JS não carrega" | Rodar `php artisan storage:link` |

---

**Última atualização**: 30/07/2026
**Versão**: 0.1.0
