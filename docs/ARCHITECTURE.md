# ARCHITECTURE.md — Arquitetura Técnica

## 1. Visão Geral

Sistema Lava Jato é um **monólito modular** implementado em Laravel, com instalação independente por cliente.

### Não é:
- ❌ Multi-tenant (um banco por cliente)
- ❌ Microserviços
- ❌ SaaS (sem assinatura)
- ❌ Arquitetura distribuída

### É:
- ✅ Monólito Laravel único
- ✅ Modular internamente (17 módulos)
- ✅ Instalação independente por cliente
- ✅ Um banco de dados por cliente
- ✅ Escalável verticalmente

---

## 2. Estrutura de Diretórios

```
app/
├── Domain/                  (Lógica de domínio/negócio)
│   └── Shared/              (Utilitários compartilhados)
├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   └── Requests/
├── Livewire/                (Componentes interativos)
│   ├── Customer/
│   ├── Vehicle/
│   └── (futuros módulos)
├── Models/                  (Modelos Eloquent)
│   └── (um arquivo por modelo)
├── Policies/                (Autorização)
├── Providers/               (Service providers)
├── Services/                (Serviços de aplicação)
└── Support/                 (Helpers, traits)

config/
├── app.php
├── database.php
├── cache.php
├── mail.php
└── (padrão Laravel)

database/
├── factories/
├── migrations/
├── seeders/
└── schema/

resources/
├── css/
│   ├── app.css              (Tailwind + customizações)
│   └── variables.css        (Tokens de design)
├── js/
│   ├── app.js
│   └── bootstrap.js
└── views/
    ├── components/          (Componentes reutilizáveis)
    ├── layouts/
    │   ├── app.blade.php    (Layout principal)
    │   └── guest.blade.php  (Layout de visitante)
    ├── pages/               (Páginas inteiras)
    │   ├── dashboard.blade.php
    │   ├── customers/
    │   └── (futuros módulos)
    └── auth/                (Autenticação)

tests/
├── Feature/                 (Testes funcionais)
└── Unit/                    (Testes unitários)

docs/
├── PROJECT_SPEC.md
├── ARCHITECTURE.md
├── DATABASE.md
├── BUSINESS_RULES.md
├── ROADMAP.md
├── TESTING.md
├── SECURITY.md
├── DEPLOYMENT.md
├── DISTRIBUTION.md
├── CHANGELOG.md
└── decisions/
    └── 0001-standalone-modular-monolith.md
```

---

## 3. Camadas da Aplicação

### 3.1 Apresentação (HTTP/Livewire)

```
Request HTTP
    ↓
Route (routes/web.php)
    ↓
Controller / Livewire Component
    ↓
View (Blade)
    ↓
Response HTML
```

**Responsabilidade**: Receber input, validar, chamar aplicação, renderizar.

**Não faz**: Lógica de negócio, acesso direto a banco.

### 3.2 Aplicação (Services)

```
Controller / Livewire
    ↓
Service (app/Services/)
    ↓
Model / Repository
    ↓
Database
```

**Responsabilidade**: Orquestrar modelos, aplicar regras, transações.

**Exemplo**:
```php
// CreateOrderService.php
class CreateOrderService {
    public function execute(CreateOrderRequest $request): ServiceOrder {
        DB::transaction(function () {
            $order = ServiceOrder::create([...]);
            
            foreach ($request->items as $item) {
                OrderItem::create([...]);
            }
            
            // Descontar estoque, atualizar comissão, etc
        });
    }
}
```

### 3.3 Domínio (Models, Domain)

```
Model (Eloquent)
    ↓
Validações, Relacionamentos
    ↓
Traits, Scopes
    ↓
Database
```

**Responsabilidade**: Estrutura de dados, validações de domínio, relacionamentos.

**Não faz**: Orquestração, múltiplas operações.

### 3.4 Dados (Banco)

MySQL com migrations, não fixtures.

---

## 4. Fluxo de uma Requisição

### Exemplo: Criar ordem de serviço

```
1. POST /orders
   ↓
2. Route → OrderController@store
   ↓
3. Form Request validação (CreateOrderRequest)
   ↓
4. Service orquestra (CreateOrderService)
   ↓
5. Models (ServiceOrder, OrderItem)
   ↓
6. Banco (INSERT orders, order_items)
   ↓
7. Response (redirect com success)
```

### Exemplo: Livewire (real-time)

```
1. User interactua com componente Livewire
   ↓
2. JavaScript dispara requisição AJAX
   ↓
3. Livewire component method executado
   ↓
4. $this->validate() ou $this->call(Service)
   ↓
5. $this->emit() ou $this->dispatch() (Livewire 3)
   ↓
6. Frontend reativo re-renderiza HTML
```

---

## 5. Módulos (Futuro)

Cada módulo segue o mesmo padrão:

```
app/
├── Models/CustomerModel.php
├── Http/Controllers/CustomerController.php
├── Livewire/Customer/CreateCustomer.php
├── Livewire/Customer/EditCustomer.php
├── Services/CreateCustomerService.php
└── Policies/CustomerPolicy.php

database/migrations/YYYY_MM_DD_create_customers_table.php
resources/views/pages/customers/
└── index.blade.php, create.blade.php, edit.blade.php

tests/
├── Feature/CustomerTest.php
└── Unit/CreateCustomerServiceTest.php
```

**Padrão** para cada módulo:
1. Model + Migration
2. Controller + Requests
3. Service (orquestração)
4. Livewire Component (UI interativa)
5. Policy (autorização)
6. Tests (Feature + Unit)
7. Views (Blade)

---

## 6. Autorização

### Por Model

```php
class Customer extends Model {
    // ...
}

class CustomerPolicy {
    public function view(User $user, Customer $customer): bool {
        return true; // Cliente próprio? (quando houver multi-user)
    }
    
    public function create(User $user): bool {
        return $user->hasPermission('create_customers');
    }
}
```

### Em Controller

```php
public function edit(Customer $customer) {
    $this->authorize('update', $customer);
    // ...
}
```

### Em View/Livewire

```php
@can('update', $customer)
    <a href="...">Editar</a>
@endcan
```

---

## 7. Validação

### Form Request

```php
// app/Http/Requests/CreateCustomerRequest.php
class CreateCustomerRequest extends FormRequest {
    public function authorize(): bool {
        return auth()->check();
    }
    
    public function rules(): array {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers',
            'phone' => 'required|regex:/^\+55/',
        ];
    }
}
```

### Em Service

```php
$validated = $request->validated(); // Já validado
$order = ServiceOrder::create($validated);
```

### Em Livewire

```php
public function save() {
    $this->validate([
        'name' => 'required|string',
        'email' => 'required|email|unique:customers',
    ]);
    
    Customer::create($this->all());
}
```

---

## 8. Relacionamentos

### Um-para-Muitos

```php
// Customer.php
class Customer extends Model {
    public function orders() {
        return $this->hasMany(ServiceOrder::class);
    }
}

// ServiceOrder.php
class ServiceOrder extends Model {
    public function customer() {
        return $this->belongsTo(Customer::class);
    }
}

// Uso
$customer->orders()->count();
$order->customer->name;
```

### Muitos-para-Muitos

```php
// ServiceOrder.php
class ServiceOrder extends Model {
    public function services() {
        return $this->belongsToMany(Service::class, 'order_services');
    }
}

// Uso
$order->services()->attach($serviceId);
$order->services;
```

---

## 9. Transações

Em operações compostas:

```php
// Service
public function execute(CreateOrderRequest $request): ServiceOrder {
    return DB::transaction(function () {
        $order = ServiceOrder::create([...]);
        
        foreach ($request->items as $item) {
            OrderItem::create([...]);
        }
        
        // Se algum falhar, tudo reverte
        return $order;
    });
}
```

---

## 10. Cache

Para dados que mudam pouco:

```php
$services = Cache::remember('services', 3600, function () {
    return Service::all();
});

// Invalidar após alteração
Cache::forget('services');
```

Sem Redis obrigatório:
- Development: File cache
- Production: File ou Database cache

---

## 11. Jobs & Queue

Se necessário queue (não obrigatório fase 0):

```php
// app/Jobs/SendOrderConfirmation.php
class SendOrderConfirmation implements ShouldQueue {
    public function handle(Mailer $mailer) {
        // Enviar email
    }
}

// Em Service
SendOrderConfirmation::dispatch($order);
```

Queue driver: `database` (não Redis)

---

## 12. Policies de Design

### ✅ Fazer

- Usar Eloquent models (não SQL raw)
- Usar service classes para orquestração
- Validar em Form Requests
- Autorizar em Policies
- Testes para cada camada
- Migrations para alterações de schema

### ❌ Evitar

- Lógica de negócio em Controllers
- Lógica de negócio em Views
- Acesso direto a banco em Livewire
- Modelos com 500+ linhas
- Queries N+1 (eager load)
- Float para dinheiro
- Configuração hardcoded (usar .env)

---

## 13. Tratamento de Erros

### Validação

```php
try {
    $this->validate([...]);
} catch (ValidationException $e) {
    $this->addError('field', 'Mensagem');
}
```

### Exception

```php
// App\Exceptions\Handler.php
public function register() {
    $this->reportable(function (Exception $e) {
        // Log, send to Sentry, etc
    });
}
```

---

## 14. Testes

### Unit

```php
class CreateOrderServiceTest extends TestCase {
    public function test_creates_order_with_items() {
        $service = new CreateOrderService();
        $order = $service->execute($request);
        
        $this->assertCount(2, $order->items);
    }
}
```

### Feature

```php
class OrderTest extends TestCase {
    public function test_user_can_create_order() {
        $response = $this->post('/orders', [...]);
        
        $this->assertDatabaseHas('service_orders', [...]);
    }
}
```

---

## 15. Logging

```php
Log::info('Order created', ['order_id' => $order->id]);
Log::error('Payment failed', ['error' => $e->getMessage()]);
```

Storage: `storage/logs/laravel.log`

---

## 16. Configuração

Sempre em `.env`, nunca hardcoded:

```env
APP_NAME="Lava Jato XXXX"
APP_URL=https://sistema.lavajatoXXX.com.br
APP_TIMEZONE=America/Sao_Paulo
ESTABLISHMENT_CNPJ="00.000.000/0000-00"
```

Em código:

```php
config('app.name')      // APP_NAME
config('app.url')       // APP_URL
env('ESTABLISHMENT_CNPJ')
```

---

**Última atualização**: 30/07/2026
**Versão**: 0.1.0
