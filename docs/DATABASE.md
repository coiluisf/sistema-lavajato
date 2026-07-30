# DATABASE.md — Convenções de Banco de Dados

## 1. Padrões Gerais

### 1.1 Naming
- **Tabelas**: `snake_case` (plural): `customers`, `service_orders`
- **Colunas**: `snake_case` (singular): `customer_id`, `created_at`
- **Chaves primárias**: `id` (autoincremento BIGINT)
- **Chaves estrangeiras**: `{tabela_singular}_id`: `customer_id`, `vehicle_id`

### 1.2 Tipos de Dados

| Tipo | Uso |
|------|-----|
| `BIGINT` | IDs, chaves primárias |
| `INT` | Contadores, quantidades pequenas |
| `VARCHAR(255)` | Strings curtas (nomes, emails) |
| `TEXT` | Strings longas (descrições) |
| `DECIMAL(15,2)` | Valores monetários |
| `DATE` | Datas sem hora |
| `DATETIME` | Data e hora |
| `TIMESTAMP` | Criação/atualização automática |
| `BOOLEAN` | Flags (0/1) |
| `JSON` | Estruturas complexas |

**Importante**: Nunca usar `FLOAT` ou `DOUBLE` para dinheiro.

### 1.3 Valores Monetários

**Decisão**: Usar `DECIMAL(15,2)` com valores em centavos.

Exemplo:
- R$ 150,00 → DECIMAL 150.00
- R$ 15,50 → DECIMAL 15.50
- R$ 0,01 → DECIMAL 0.01

Motivo:
- Sem perda de precisão
- SQL nativo suporta cálculos
- Legível (15.50 = 15 reais e 50 centavos)
- Evita arredondamentos

Alternativa rejeitada: armazenar centavos como INT (0, 1550, 1500)
- Menos legível
- Obriga conversão em aplicação

---

## 2. Timestamps

Todas as tabelas (com exceção de tabelas de referência):

```php
$table->timestamps(); // created_at, updated_at
```

Formato: `2026-07-30 14:30:45` (UTC ou timezone do servidor)

Timezone: `America/Sao_Paulo` (configurado em Laravel)

---

## 3. Chaves Estrangeiras

Sempre usar:

```php
$table->foreignId('customer_id')->constrained();
```

Isso cria:
- Coluna `customer_id` (BIGINT)
- Índice em `customer_id`
- Constraint: `FOREIGN KEY (customer_id) REFERENCES customers(id)`

Opção de delete:

```php
->constrained()->onDelete('cascade');    // Cascata
->constrained()->onDelete('restrict');   // Recusa deletar pai
->nullable()->constrained()->onDelete('set null'); // NULL se pai deletado
```

**Usar `cascade` com cuidado** — pode resultar em perda de dados.

---

## 4. Índices

Adicionar em colunas frequentemente consultadas:

```php
// Chaves estrangeiras (automático com constrainedForeignId)
$table->foreignId('customer_id')->constrained();

// Email (único)
$table->string('email')->unique();

// Busca por status
$table->string('status')->index();

// Datas para filtros
$table->date('service_date')->index();

// Índice composto
$table->index(['customer_id', 'created_at']);
```

---

## 5. Soft Deletes

Apenas quando necessário (nem sempre):

```php
$table->softDeletes(); // Adiciona deleted_at
```

**Usar somente se**:
- Dados são auditados (manter histórico)
- Operação é frequentemente desfeita
- Relatório histórico consultado

**Não usar em**: configurações temporárias, logs de uma hora.

Ao consultar, excluder deletados automaticamente:

```php
// Excluir deletados
Customer::all(); // Usa global scope

// Incluir deletados
Customer::withTrashed()->all();

// Apenas deletados
Customer::onlyTrashed()->all();
```

---

## 6. Transações

Em operações compostas (vários inserts/updates):

```php
DB::transaction(function () {
    $order = ServiceOrder::create([...]);
    
    foreach ($services as $service) {
        OrderItem::create([
            'order_id' => $order->id,
            'service_id' => $service->id,
        ]);
    }
    
    // Tudo salvo ou tudo revertido
});
```

---

## 7. Auditoria

Para operações sensíveis (deletar cliente, alterar preço), registrar:

```php
// audit_logs table
$table->bigIncrements('id');
$table->string('action'); // 'create', 'update', 'delete'
$table->string('model'); // Qual modelo foi alterado
$table->bigInteger('model_id');
$table->bigInteger('user_id')->nullable(); // Quem fez
$table->text('changes'); // JSON das mudanças
$table->timestamp('created_at');
```

Usar listeners do Eloquent:

```php
class Customer extends Model {
    protected static function booted() {
        static::deleting(function ($customer) {
            AuditLog::create([
                'action' => 'delete',
                'model' => 'Customer',
                'model_id' => $customer->id,
                'user_id' => auth()->id(),
                'changes' => json_encode($customer->toArray()),
            ]);
        });
    }
}
```

---

## 8. Enums (Status)

Em vez de strings, usar Enums PHP:

```php
enum OrderStatus: string {
    case PENDING = 'pending';
    case IN_PROGRESS = 'in_progress';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
}

// Tabela
$table->string('status')->default(OrderStatus::PENDING->value);

// Modelo
public $casts = [
    'status' => OrderStatus::class,
];

// Usar
$order->status = OrderStatus::COMPLETED;
$order->save();

if ($order->status === OrderStatus::COMPLETED) { ... }
```

---

## 9. Migrations

Estrutura:

```bash
database/migrations/YYYY_MM_DD_HHMMSS_create_customers_table.php
```

Exemplo:

```php
public function up(): void
{
    Schema::create('customers', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('phone')->nullable();
        $table->text('address')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('customers');
}
```

**Importante**: Sempre implementar `down()` para rollback.

Conventions:
- Coluna opcional? Use `->nullable()`
- Coluna padrão? Use `->default(value)`
- Coluna única? Use `->unique()`
- Coluna indexada? Use `->index()`

---

## 10. Exemplo Completo

```php
Schema::create('service_orders', function (Blueprint $table) {
    $table->id();
    
    // Relacionamentos
    $table->foreignId('customer_id')->constrained();
    $table->foreignId('vehicle_id')->constrained();
    $table->foreignId('employee_id')->nullable()->constrained();
    
    // Dados
    $table->decimal('total_amount', 15, 2)->default(0);
    $table->string('payment_method')->nullable(); // 'cash', 'card', 'pix'
    $table->text('notes')->nullable();
    
    // Status
    $table->string('status')->default('pending'); // pending, in_progress, completed, cancelled
    
    // Datas
    $table->dateTime('started_at')->nullable();
    $table->dateTime('completed_at')->nullable();
    
    // Auditoria
    $table->timestamps();
    $table->softDeletes();
    
    // Índices
    $table->index('customer_id');
    $table->index('vehicle_id');
    $table->index('status');
    $table->index('created_at');
    $table->index(['customer_id', 'created_at']);
});
```

---

## 11. Locale do Banco

Sempre criar com:

```sql
CREATE DATABASE lavajatoXXX_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;
```

Isso permite:
- Caracteres UTF-8 (acentos, símbolos)
- Comparação case-insensitive
- Suporte a emoji

---

## 12. Performance

Não criar índices desnecessários (aumenta tamanho, desacelera inserts).

Índices necessários:
- Chaves primárias ✅
- Chaves estrangeiras ✅
- Colunas em WHERE frequentes ✅
- Colunas em ORDER BY ✅
- Colunas em JOIN ✅

Avoid:
- Coluna não consultada ❌
- Índice em coluna com poucos valores únicos ❌
- Múltiplos índices na mesma coluna ❌

---

## 13. Backup

Estrutura de backup por cliente:

```bash
# Backup diário
mysqldump --single-transaction lavajatoXXX_db > backup-$(date +%Y%m%d).sql

# Com compressão
mysqldump --single-transaction lavajatoXXX_db | gzip > backup-$(date +%Y%m%d).sql.gz

# Restore
mysql lavajatoXXX_db < backup-YYYYMMDD.sql
```

---

**Última atualização**: 30/07/2026
**Versão**: 0.1.0
