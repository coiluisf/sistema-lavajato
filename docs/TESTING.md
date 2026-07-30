# TESTING.md — Estratégia de Testes

## 1. Estrutura de Testes

```
tests/
├── Feature/
│   ├── AuthTest.php
│   ├── CustomerTest.php
│   └── (outros módulos)
└── Unit/
    ├── Services/
    │   └── CreateOrderServiceTest.php
    └── Models/
        └── CustomerTest.php
```

## 2. Framework: Pest

Utilizamos **Pest** (construído sobre PHPUnit, mais elegante).

### Setup

```bash
# Já instalado
composer require pestphp/pest --dev
php artisan pest:install
```

### Executar

```bash
# Todos os testes
php artisan test

# Apenas Feature
php artisan test tests/Feature

# Um arquivo específico
php artisan test tests/Feature/CustomerTest.php

# Com coverage
php artisan test --coverage

# Watch (re-run ao salvar)
php artisan test --watch
```

## 3. Testes Feature (Funcionais)

Testam fluxo completo: HTTP → Database → Response.

### Exemplo

```php
<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    #[Test]
    public function user_can_create_customer(): void
    {
        $response = $this->post('/customers', [
            'name' => 'João Silva',
            'email' => 'joao@example.com',
            'phone' => '+5511987654321',
        ]);

        $response->assertRedirect('/customers');
        $this->assertDatabaseHas('customers', [
            'name' => 'João Silva',
        ]);
    }

    #[Test]
    public function email_must_be_unique(): void
    {
        Customer::factory()->create(['email' => 'joao@example.com']);

        $response = $this->post('/customers', [
            'name' => 'João Outro',
            'email' => 'joao@example.com',
        ]);

        $response->assertSessionHasErrors('email');
    }

    #[Test]
    public function customer_can_be_updated(): void
    {
        $customer = Customer::factory()->create();

        $response = $this->put("/customers/{$customer->id}", [
            'name' => 'João Atualizado',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'João Atualizado',
        ]);
    }

    #[Test]
    public function customer_can_be_deleted(): void
    {
        $customer = Customer::factory()->create();

        $response = $this->delete("/customers/{$customer->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
    }
}
```

## 4. Testes Unit

Testam lógica isolada (services, models).

### Exemplo

```php
<?php

namespace Tests\Unit;

use App\Services\CreateOrderService;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CreateOrderServiceTest extends TestCase
{
    #[Test]
    public function service_creates_order_with_correct_total(): void
    {
        $service = new CreateOrderService();
        
        $order = $service->execute([
            'customer_id' => $customerId,
            'services' => [1, 2],
        ]);

        $this->assertEquals(150.50, $order->total_amount);
        $this->assertCount(2, $order->items);
    }
}
```

## 5. Banco para Testes

Usa SQLite em memória por padrão (rápido):

```env
# .env.testing
DB_CONNECTION=sqlite
DB_DATABASE=:memory:
```

Ou arquivo:

```env
DB_CONNECTION=sqlite
DB_DATABASE=storage/testing.sqlite
```

## 6. Migrations em Testes

Migrations rodam automaticamente antes de cada teste:

```php
// Já feito em TestCase base
protected function setUp(): void {
    parent::setUp();
    $this->artisan('migrate');
}
```

## 7. Factories

Para criar dados de teste:

```php
// database/factories/CustomerFactory.php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phone(),
        ];
    }
}

// Usar em teste
$customer = Customer::factory()->create();
$customers = Customer::factory(5)->create();
```

## 8. Seeding para Testes

```php
// database/seeders/TestSeeder.php
class TestSeeder extends Seeder
{
    public function run(): void
    {
        Service::factory(5)->create();
    }
}

// Em teste
$this->seed(TestSeeder::class);
```

## 9. Testes de Autorização

```php
#[Test]
public function unauthorized_user_cannot_delete_customer(): void
{
    $customer = Customer::factory()->create();
    $otherUser = User::factory()->create();

    $response = $this
        ->actingAs($otherUser)
        ->delete("/customers/{$customer->id}");

    $response->assertForbidden();
}
```

## 10. Testes de Validação

```php
#[Test]
public function name_is_required(): void
{
    $response = $this->post('/customers', [
        'email' => 'test@example.com',
    ]);

    $response->assertSessionHasErrors('name');
}

#[Test]
public function phone_must_be_valid_format(): void
{
    $response = $this->post('/customers', [
        'name' => 'João',
        'phone' => 'invalid',
    ]);

    $response->assertSessionHasErrors('phone');
}
```

## 11. Testes de Livewire

```php
<?php

namespace Tests\Feature;

use Livewire\Livewire;
use Tests\TestCase;

class CreateCustomerComponentTest extends TestCase
{
    #[Test]
    public function component_renders(): void
    {
        Livewire::test('customer.create-customer')
            ->assertStatus(200);
    }

    #[Test]
    public function can_create_customer_via_component(): void
    {
        Livewire::test('customer.create-customer')
            ->set('name', 'João')
            ->set('email', 'joao@example.com')
            ->call('save')
            ->assertRedirect('/customers');

        $this->assertDatabaseHas('customers', [
            'email' => 'joao@example.com',
        ]);
    }
}
```

## 12. Testes de API (Futuro)

```php
#[Test]
public function api_returns_customers(): void
{
    Customer::factory(3)->create();

    $response = $this->getJson('/api/customers');

    $response->assertStatus(200)
        ->assertJsonCount(3);
}
```

## 13. Coverage

Verificar quais linhas estão cobertas:

```bash
php artisan test --coverage

# Gerar HTML report
php artisan test --coverage --coverage-html=storage/coverage
```

Meta: 70%+ de cobertura.

## 14. Boas Práticas

### ✅ Fazer

- Nomear testes descritivamente: `test_user_can_create_customer`
- Um assertion principal por teste
- Usar factories para dados
- Isolar testes (cada um independente)
- Testar casos de sucesso E erro
- Testar validações

### ❌ Evitar

- Testes interdependentes
- Testes muito longos
- Múltiplas assertions sem relação
- Mock excessivo
- Comentários explicando óbvio

## 15. Fase 0 - Testes Obrigatórios

Por enquanto, testes básicos:

```php
test('home page responds with success', function () {
    $response = $this->get('/');
    $response->assertStatus(200);
});

test('layout renders correctly', function () {
    $response = $this->get('/');
    $response->assertViewHas('title');
});

test('locale is configured correctly', function () {
    $this->assertEquals('pt_BR', config('app.locale'));
});

test('timezone is configured correctly', function () {
    $this->assertEquals('America/Sao_Paulo', config('app.timezone'));
});
```

---

**Última atualização**: 30/07/2026
**Versão**: 0.1.0
