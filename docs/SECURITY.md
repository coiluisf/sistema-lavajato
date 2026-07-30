# SECURITY.md — Segurança

## 1. Autenticação

Fase 1: Laravel Auth + Senha com Hash (bcrypt).

```php
// Hash de senha
$user->password = Hash::make('password');

// Verificar
Hash::check('password', $user->password);
```

## 2. Autorização

Políticas por modelo:

```php
class CustomerPolicy {
    public function delete(User $user, Customer $customer): bool {
        return $user->isAdmin() || $user->id === $customer->owner_id;
    }
}

// Em controller
$this->authorize('delete', $customer);
```

## 3. CSRF Protection

Automático em Laravel:

```blade
<form method="POST">
    @csrf
    <!-- campos -->
</form>
```

Livewire já protege automaticamente.

## 4. XSS Prevention

Usar `{{ }}` no Blade (escapa HTML):

```blade
<p>{{ $customer->name }}</p>  <!-- Escapado -->
<p>{!! $html !!}</p>          <!-- Raw (evitar) -->
```

Em Livewire:

```php
$this->name = $request->input('name'); // Escapado automaticamente
```

## 5. SQL Injection

Usar Eloquent (preparadas):

```php
// ✅ Seguro
$customers = Customer::where('name', $name)->get();

// ✅ Seguro
$customers = DB::select('SELECT * FROM customers WHERE name = ?', [$name]);

// ❌ Perigoso (evitar)
$customers = DB::select("SELECT * FROM customers WHERE name = '$name'");
```

## 6. Validação de Input

Form Requests:

```php
class CreateCustomerRequest extends FormRequest {
    public function rules(): array {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers',
            'phone' => 'required|regex:/^\+55/',
        ];
    }
}
```

## 7. Rate Limiting

Evitar brute force:

```php
// routes/web.php
Route::middleware('throttle:6,1')->group(function () {
    Route::post('/login', 'AuthController@login');
});
```

## 8. Senhas

### Requisitos
- Mínimo 8 caracteres
- Mínimo 1 letra maiúscula
- Mínimo 1 número
- Mínimo 1 caractere especial (opcional)

```php
'password' => 'required|min:8|regex:/[A-Z]/|regex:/[0-9]/'
```

### Recuperação
- Email com token temporário (1 hora)
- Sem expirar senha (cliente decide mudar)

## 9. Logs & Auditoria

Registrar:
- ✅ Login/Logout
- ✅ Criar/alterar/deletar customer
- ✅ Alterar preço de serviço
- ✅ Pagamento recebido
- ✅ Caixa aberto/fechado

```php
Log::info('Customer deleted', [
    'customer_id' => $customer->id,
    'user_id' => auth()->id(),
]);

// Storage: storage/logs/laravel.log
```

## 10. Proteção de Arquivos

Uploads privados (não em `public/`):

```php
// storage/app/private/
$path = Storage::disk('private')->put('receipts', $file);

// Download autenticado
return Storage::disk('private')->download($path);
```

Validar tipo de arquivo:

```php
'logo' => 'required|image|mimes:jpg,png|max:2048',
```

## 11. Dados Sensíveis

❌ NÃO colocar em código:
- Senhas
- Tokens
- Chaves de API
- Credenciais de banco

✅ Usar `.env`:

```env
DB_PASSWORD=senha-segura
MAIL_PASSWORD=token-email
API_KEY=chave-secreta
```

✅ Usar `config/`:

```php
config('database.default')
config('services.twilio.auth_token')
```

## 12. SSL/TLS

Sempre HTTPS em produção:

```php
// config/app.php (ou .env)
'url' => env('APP_URL', 'https://sistema.lavajatoXXX.com.br'),

// Middleware força HTTPS
\Illuminate\Support\Facades\URL::forceScheme('https');
```

## 13. CORS (Se houver API)

```php
// config/cors.php
'paths' => ['api/*'],
'allowed_origins' => [env('APP_URL')],
'allowed_methods' => ['GET', 'POST', 'PUT', 'DELETE'],
```

## 14. Backup & Disaster Recovery

Cliente responsável, mas documentar:

```bash
# Backup diário (script do cliente)
0 2 * * * mysqldump lavajatoXXX_db | gzip > /backup/$(date +%Y%m%d).sql.gz
```

## 15. LGPD (Lei Geral de Proteção de Dados)

### Consentimento
- [ ] Termos de uso aceptados
- [ ] Política de privacidade clara

### Direitos do Usuário
- [ ] Acessar dados pessoais (export)
- [ ] Corrigir dados
- [ ] Deletar dados ("direito ao esquecimento")
- [ ] Portabilidade

### Implementar

```php
// Future: endpoint /api/export-personal-data
// Future: endpoint /api/delete-account
```

## 16. Monitoramento

Revisar logs regularmente:

```bash
tail -f storage/logs/laravel.log

# Procurar por erros
grep ERROR storage/logs/laravel.log
```

## 17. Fases Futuras

- **Fase 1**: 2FA (autenticação de dois fatores)
- **Fase X**: OAuth (Google/GitHub login)
- **Fase X**: API key para integrações

## 18. Checklist de Segurança

Antes de ir a produção:

- [ ] Senhas com hash (bcrypt)
- [ ] CSRF protection ativa
- [ ] XSS protection (Blade escapa)
- [ ] SQL injection evitado (Eloquent)
- [ ] HTTPS configurado
- [ ] `.env` não em Git
- [ ] `APP_DEBUG=false` em produção
- [ ] Logs monitorados
- [ ] Backup estratégia ativa
- [ ] Permissões de arquivo corretas (storage não público)

---

**Última atualização**: 30/07/2026
**Versão**: 0.1.0
