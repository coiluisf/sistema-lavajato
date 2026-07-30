<?php

namespace Tests\Feature;

use App\Models\ConfiguracaoRecibo;
use App\Models\ConfiguracaoSistema;
use App\Models\Estabelecimento;
use App\Models\HorarioFuncionamento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Estabelecimento $estabelecimento;

    protected function setUp(): void
    {
        parent::setUp();

        app()['cache']->forget('spatie.permission.cache');

        Permission::firstOrCreate(['name' => 'settings.view']);
        Permission::firstOrCreate(['name' => 'settings.update']);
        Permission::firstOrCreate(['name' => 'settings.appearance.update']);

        $role = Role::firstOrCreate(['name' => 'manager']);
        $role->syncPermissions(['settings.view', 'settings.update', 'settings.appearance.update']);

        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'active' => true,
        ]);
        $this->user->assignRole('manager');

        $this->estabelecimento = Estabelecimento::create([
            'chave' => 'principal',
            'nome_fantasia' => 'Lava Jato Test',
            'ativo' => true,
        ]);
        for ($i = 0; $i < 7; $i++) {
            HorarioFuncionamento::create([
                'dia_semana' => $i,
                'aberto' => $i >= 1 && $i <= 5,
                'abre_as' => $i >= 1 && $i <= 5 ? '08:00' : null,
                'fecha_as' => $i >= 1 && $i <= 5 ? '18:00' : null,
            ]);
        }

        ConfiguracaoRecibo::firstOrCreate(
            ['chave' => 'principal'],
            ['exibir_documento' => true, 'exibir_telefone' => true]
        );

        ConfiguracaoSistema::firstOrCreate(
            ['chave' => 'principal'],
            ['fuso_horario' => 'America/Sao_Paulo']
        );
    }

    // Access Control Tests
    public function test_unauthenticated_user_cannot_view_settings(): void
    {
        $this->get('/configuracoes')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_settings(): void
    {
        $this->actingAs($this->user)
            ->get('/configuracoes')
            ->assertOk()
            ->assertViewHas('estabelecimento')
            ->assertViewHas('horarios')
            ->assertViewHas('recibos')
            ->assertViewHas('configuracao');
    }

    // Establishment Data Tests
    public function test_update_establishment_requires_nome_fantasia(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/estabelecimento', [
                'nome_fantasia' => '',
                'razao_social' => 'Test',
            ])
            ->assertSessionHasErrors('nome_fantasia');
    }

    public function test_update_establishment_with_valid_data(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/estabelecimento', [
                'nome_fantasia' => 'Novo Nome',
                'razao_social' => 'Nova Razão Social',
                'tipo_documento' => 'cnpj',
                'documento' => '11.222.333/0001-81',
                'inscricao_estadual' => '123.456.789.012',
                'responsavel' => 'João Silva',
                'inicio_atividades' => '2026-01-15',
                'descricao' => 'Descrição do lava jato',
                'cep' => '12345-678',
                'logradouro' => 'Rua Principal',
                'numero' => '123',
                'complemento' => 'Apto 45',
                'bairro' => 'Centro',
                'cidade' => 'São Paulo',
                'estado' => 'SP',
                'referencia' => 'Perto da praça',
                'telefone' => '(11) 9876-5432',
                'whatsapp' => '(11) 9876-5432',
                'email' => 'contato@lavajato.com',
                'site' => 'https://lavajato.com.br',
                'instagram' => '@lavajato',
                'facebook' => 'https://facebook.com/lavajato',
                'texto_atendimento' => 'Bem-vindo ao nosso lava jato',
            ])
            ->assertRedirect('/configuracoes')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('estabelecimentos', [
            'nome_fantasia' => 'Novo Nome',
            'razao_social' => 'Nova Razão Social',
        ]);
    }

    public function test_update_establishment_with_invalid_cpf(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/estabelecimento', [
                'nome_fantasia' => 'Test',
                'tipo_documento' => 'cpf',
                'documento' => '000.000.000-00',
            ])
            ->assertSessionHasErrors('documento');
    }

    public function test_update_establishment_with_invalid_cnpj(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/estabelecimento', [
                'nome_fantasia' => 'Test',
                'tipo_documento' => 'cnpj',
                'documento' => '00.000.000/0000-00',
            ])
            ->assertSessionHasErrors('documento');
    }

    public function test_update_establishment_email_validation(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/estabelecimento', [
                'nome_fantasia' => 'Test',
                'email' => 'invalid-email',
            ])
            ->assertSessionHasErrors('email');
    }

    public function test_update_establishment_site_validation(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/estabelecimento', [
                'nome_fantasia' => 'Test',
                'site' => 'not a url',
            ])
            ->assertSessionHasErrors('site');
    }

    public function test_update_establishment_estado_must_be_two_chars(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/estabelecimento', [
                'nome_fantasia' => 'Test',
                'estado' => 'SPP',
            ])
            ->assertSessionHasErrors('estado');
    }

    // Business Hours Tests
    public function test_update_business_hours(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/horarios', [
                'horarios' => [
                    [
                        'dia_semana' => 0,
                        'aberto' => false,
                        'observacao' => 'Fechado',
                    ],
                    [
                        'dia_semana' => 1,
                        'aberto' => true,
                        'abre_as' => '08:00',
                        'fecha_as' => '18:00',
                    ],
                ],
            ])
            ->assertRedirect('/configuracoes')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('horarios_funcionamento', [
            'dia_semana' => 1,
            'aberto' => true,
        ]);
    }

    public function test_update_business_hours_requires_times_when_open(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/horarios', [
                'horarios' => [
                    [
                        'dia_semana' => 1,
                        'aberto' => true,
                        'abre_as' => '',
                        'fecha_as' => '18:00',
                    ],
                ],
            ])
            ->assertSessionHasErrors('horarios.0.abre_as');
    }

    public function test_update_business_hours_with_break_times(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/horarios', [
                'horarios' => [
                    [
                        'dia_semana' => 1,
                        'aberto' => true,
                        'abre_as' => '08:00',
                        'fecha_as' => '18:00',
                        'intervalo_inicio' => '12:00',
                        'intervalo_fim' => '13:00',
                    ],
                ],
            ])
            ->assertRedirect('/configuracoes');

        $horario = HorarioFuncionamento::where('dia_semana', 1)->first();
        $this->assertEquals('12:00', $horario->intervalo_inicio->format('H:i'));
        $this->assertEquals('13:00', $horario->intervalo_fim->format('H:i'));
    }

    public function test_business_hours_time_format_validation(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/horarios', [
                'horarios' => [
                    [
                        'dia_semana' => 1,
                        'aberto' => true,
                        'abre_as' => '25:00',
                        'fecha_as' => '18:00',
                    ],
                ],
            ])
            ->assertSessionHasErrors('horarios.0.abre_as');
    }

    // Appearance Tests
    public function test_update_appearance_colors(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/aparencia', [
                'cor_primaria' => '#FF0000',
                'cor_secundaria' => '#00FF00',
                'cor_destaque' => '#0000FF',
                'exibir_nome_com_logo' => true,
            ])
            ->assertRedirect('/configuracoes')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('estabelecimentos', [
            'cor_primaria' => '#FF0000',
            'cor_secundaria' => '#00FF00',
            'cor_destaque' => '#0000FF',
        ]);
    }

    public function test_color_validation_requires_valid_hex(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/aparencia', [
                'cor_primaria' => 'invalid-color',
            ])
            ->assertSessionHasErrors('cor_primaria');
    }

    public function test_upload_logo_successfully(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('logo.png', 100, 100);

        $this->actingAs($this->user)
            ->post('/configuracoes/aparencia', [
                'logo' => $file,
            ])
            ->assertRedirect('/configuracoes')
            ->assertSessionHas('success');

        Storage::disk('public')->assertExists('establishment/logo.png');
    }

    public function test_logo_file_size_validation(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('logo.png')->size(3000); // 3MB

        $this->actingAs($this->user)
            ->post('/configuracoes/aparencia', [
                'logo' => $file,
            ])
            ->assertSessionHasErrors('logo');
    }

    public function test_logo_mime_type_validation(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('logo.txt', 100, 'text/plain');

        $this->actingAs($this->user)
            ->post('/configuracoes/aparencia', [
                'logo' => $file,
            ])
            ->assertSessionHasErrors('logo');
    }

    public function test_upload_favicon_successfully(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('favicon.ico', 32, 32);

        $this->actingAs($this->user)
            ->post('/configuracoes/aparencia', [
                'favicon' => $file,
            ])
            ->assertRedirect('/configuracoes')
            ->assertSessionHas('success');

        Storage::disk('public')->assertExists('establishment/favicon.ico');
    }

    public function test_favicon_file_size_validation(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('favicon.ico')->size(600); // 600KB

        $this->actingAs($this->user)
            ->post('/configuracoes/aparencia', [
                'favicon' => $file,
            ])
            ->assertSessionHasErrors('favicon');
    }

    public function test_delete_logo(): void
    {
        Storage::fake('public');

        // First upload
        $file = UploadedFile::fake()->image('logo.png');
        $this->actingAs($this->user)
            ->post('/configuracoes/aparencia', ['logo' => $file]);

        $this->assertDatabaseHas('estabelecimentos', [
            'id' => $this->estabelecimento->id,
        ]);

        // Now delete
        $this->actingAs($this->user)
            ->delete('/configuracoes/logo')
            ->assertRedirect('/configuracoes')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('estabelecimentos', [
            'id' => $this->estabelecimento->id,
            'logo_path' => null,
        ]);
    }

    public function test_delete_favicon(): void
    {
        Storage::fake('public');

        // First upload
        $file = UploadedFile::fake()->image('favicon.ico');
        $this->actingAs($this->user)
            ->post('/configuracoes/aparencia', ['favicon' => $file]);

        // Now delete
        $this->actingAs($this->user)
            ->delete('/configuracoes/favicon')
            ->assertRedirect('/configuracoes')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('estabelecimentos', [
            'id' => $this->estabelecimento->id,
            'favicon_path' => null,
        ]);
    }

    public function test_uploading_new_logo_removes_old(): void
    {
        Storage::fake('public');

        // Upload first logo
        $file1 = UploadedFile::fake()->image('logo1.png');
        $this->actingAs($this->user)->post('/configuracoes/aparencia', ['logo' => $file1]);

        $firstPath = $this->estabelecimento->fresh()->logo_path;
        $this->assertNotNull($firstPath);

        // Upload second logo
        $file2 = UploadedFile::fake()->image('logo2.png');
        $this->actingAs($this->user)->post('/configuracoes/aparencia', ['logo' => $file2]);

        $secondPath = $this->estabelecimento->fresh()->logo_path;
        $this->assertNotEquals($firstPath, $secondPath);

        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);
    }

    // Receipt Configuration Tests
    public function test_update_receipt_configuration(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/recibos', [
                'nome_exibido' => 'Lava Jato Premium',
                'exibir_documento' => true,
                'exibir_telefone' => true,
                'exibir_endereco' => false,
                'exibir_logo' => true,
                'mensagem_agradecimento' => 'Obrigado pela preferência!',
                'texto_rodape' => 'Volte sempre',
                'termos_observacoes' => 'Observe as condições',
            ])
            ->assertRedirect('/configuracoes')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('configuracoes_recibo', [
            'nome_exibido' => 'Lava Jato Premium',
            'exibir_documento' => true,
        ]);
    }

    public function test_receipt_nome_exibido_max_length(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/recibos', [
                'nome_exibido' => str_repeat('A', 256),
            ])
            ->assertSessionHasErrors('nome_exibido');
    }

    public function test_receipt_mensagem_agradecimento_max_length(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/recibos', [
                'mensagem_agradecimento' => str_repeat('A', 501),
            ])
            ->assertSessionHasErrors('mensagem_agradecimento');
    }

    // System Configuration Tests
    public function test_update_system_configuration(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/configuracao', [
                'fuso_horario' => 'America/Sao_Paulo',
                'formato_data' => 'dd/mm/aaaa',
                'formato_hora' => '24h',
                'exibir_segundos' => true,
                'itens_por_pagina' => 20,
                'tema_visual' => 'dark',
            ])
            ->assertRedirect('/configuracoes')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('configuracoes_sistema', [
            'fuso_horario' => 'America/Sao_Paulo',
            'formato_data' => 'dd/mm/aaaa',
        ]);
    }

    public function test_configuration_requires_valid_timezone(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/configuracao', [
                'fuso_horario' => 'Invalid/Timezone',
            ])
            ->assertSessionHasErrors('fuso_horario');
    }

    public function test_configuration_formato_data_validation(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/configuracao', [
                'formato_data' => 'invalid-format',
            ])
            ->assertSessionHasErrors('formato_data');
    }

    public function test_configuration_formato_hora_validation(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/configuracao', [
                'formato_hora' => '12',
            ])
            ->assertSessionHasErrors('formato_hora');
    }

    public function test_configuration_itens_por_pagina_allowed_values(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/configuracao', [
                'itens_por_pagina' => 30,
            ])
            ->assertSessionHasErrors('itens_por_pagina');

        $this->actingAs($this->user)
            ->post('/configuracoes/configuracao', [
                'itens_por_pagina' => 50,
            ])
            ->assertRedirect('/configuracoes');
    }

    public function test_configuration_tema_visual_validation(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/configuracao', [
                'tema_visual' => 'invalid-theme',
            ])
            ->assertSessionHasErrors('tema_visual');
    }

    // Integration Tests
    public function test_establishment_service_caches_data(): void
    {
        $service = app('App\Services\EstabelecimentoService');

        $first = $service->obter();
        $second = $service->obter();

        $this->assertSame($first->id, $second->id);
    }

    public function test_default_horarios_generated_on_first_access(): void
    {
        HorarioFuncionamento::query()->delete();

        $this->actingAs($this->user)
            ->get('/configuracoes');

        $this->assertDatabaseCount('horarios_funcionamento', 7);
    }

    public function test_default_recibo_config_created(): void
    {
        ConfiguracaoRecibo::query()->delete();

        $this->actingAs($this->user)
            ->get('/configuracoes')
            ->assertViewHas('recibos');

        $this->assertDatabaseCount('configuracoes_recibo', 1);
    }

    public function test_default_system_config_created(): void
    {
        ConfiguracaoSistema::query()->delete();

        $this->actingAs($this->user)
            ->get('/configuracoes')
            ->assertViewHas('configuracao');

        $this->assertDatabaseCount('configuracoes_sistema', 1);
    }

    public function test_principal_establishment_always_retrieved(): void
    {
        $this->actingAs($this->user)
            ->get('/configuracoes')
            ->assertViewHas('estabelecimento', fn ($est) => $est->chave === 'principal');
    }

    public function test_multiple_updates_maintain_single_record(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/estabelecimento', ['nome_fantasia' => 'First'])
            ->assertRedirect();

        $this->actingAs($this->user)
            ->post('/configuracoes/estabelecimento', ['nome_fantasia' => 'Second'])
            ->assertRedirect();

        $this->assertDatabaseCount('estabelecimentos', 1);
        $this->assertDatabaseHas('estabelecimentos', ['nome_fantasia' => 'Second']);
    }

    public function test_old_form_values_persisted_on_validation_error(): void
    {
        $this->actingAs($this->user)
            ->post('/configuracoes/estabelecimento', [
                'nome_fantasia' => 'Test Name',
                'email' => 'invalid-email',
            ])
            ->assertSessionHas('errors')
            ->assertSessionHasInput('nome_fantasia', 'Test Name');
    }
}
