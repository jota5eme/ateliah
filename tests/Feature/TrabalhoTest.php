<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Peca;
use App\Models\Servico;
use App\Models\TipoPeca;
use App\Models\TipoServico;
use App\Models\Trabalho;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TrabalhoTest extends TestCase
{
    use RefreshDatabase;

    private function funcionario(): User
    {
        return User::factory()->create(['nivel_acesso' => 'funcionario']);
    }

    private function admin(): User
    {
        return User::factory()->create(['nivel_acesso' => 'administrador']);
    }

    private function payloadPecas(TipoServico $tipoServico): array
    {
        return [
            [
                'tipo_peca' => 'vestido',
                'servicos' => [
                    ['tipo_servico_id' => $tipoServico->id, 'valor' => 120.00],
                ],
            ],
            [
                'tipo_peca' => 'calca',
                'servicos' => [
                    ['tipo_servico_id' => $tipoServico->id, 'valor' => 30.00],
                ],
            ],
        ];
    }

    public function test_authorized_user_can_create_trabalho_with_pecas_e_servicos(): void
    {
        $user = $this->funcionario();
        $client = Client::factory()->create();
        $tipoServico = TipoServico::factory()->create();

        $response = $this->actingAs($user)->post('/trabalhos', [
            'client_id' => $client->id,
            'data_abertura' => now()->format('Y-m-d'),
            'data_entrega_prevista' => now()->addWeek()->format('Y-m-d'),
            'sinal_adiantamento' => 50.00,
            'forma_pagamento' => 'pix',
            'pecas' => $this->payloadPecas($tipoServico),
        ]);

        $response->assertRedirect(route('trabalhos.index'));
        $this->assertDatabaseHas('trabalhos', ['client_id' => $client->id, 'valor_total' => 150.00, 'valor_restante' => 100.00]);
        $this->assertDatabaseHas('pecas', ['tipo_peca' => 'vestido']);
        $this->assertDatabaseHas('pecas', ['tipo_peca' => 'calca']);
        $this->assertDatabaseHas('servicos', ['valor' => 120.00]);
        $this->assertDatabaseHas('servicos', ['valor' => 30.00]);
    }

    public function test_cannot_create_trabalho_with_sinal_maior_que_o_valor_total(): void
    {
        // Regressão: sinal_adiantamento só validava numeric|min:0, sem teto —
        // dava pra cadastrar um sinal maior que a soma dos serviços, deixando
        // valor_restante negativo persistido.
        $user = $this->funcionario();
        $client = Client::factory()->create();
        $tipoServico = TipoServico::factory()->create();

        $response = $this->actingAs($user)->post('/trabalhos', [
            'client_id' => $client->id,
            'data_abertura' => now()->format('Y-m-d'),
            'data_entrega_prevista' => now()->addWeek()->format('Y-m-d'),
            'sinal_adiantamento' => 999.00,
            'forma_pagamento' => 'pix',
            'pecas' => $this->payloadPecas($tipoServico),
        ]);

        $response->assertSessionHasErrors('sinal_adiantamento');
        $this->assertDatabaseMissing('trabalhos', ['client_id' => $client->id]);
    }

    public function test_cannot_create_trabalho_with_forma_pagamento_invalida(): void
    {
        $user = $this->funcionario();
        $client = Client::factory()->create();
        $tipoServico = TipoServico::factory()->create();

        $response = $this->actingAs($user)->post('/trabalhos', [
            'client_id' => $client->id,
            'data_abertura' => now()->format('Y-m-d'),
            'data_entrega_prevista' => now()->addWeek()->format('Y-m-d'),
            'forma_pagamento' => 'boleto-fantasma',
            'pecas' => $this->payloadPecas($tipoServico),
        ]);

        $response->assertSessionHasErrors('forma_pagamento');
    }

    public function test_deleting_a_trabalho_removes_peca_photos_from_storage(): void
    {
        Storage::fake('public');
        $user = $this->funcionario();
        $client = Client::factory()->create();
        $tipoServico = TipoServico::factory()->create();

        $this->actingAs($user)->post('/trabalhos', [
            'client_id' => $client->id,
            'data_abertura' => now()->format('Y-m-d'),
            'data_entrega_prevista' => now()->addWeek()->format('Y-m-d'),
            'forma_pagamento' => 'pix',
            'pecas' => [
                [
                    'tipo_peca' => 'vestido',
                    'fotos' => [UploadedFile::fake()->image('vestido.jpg')],
                    'servicos' => [
                        ['tipo_servico_id' => $tipoServico->id, 'valor' => 100.00],
                    ],
                ],
            ],
        ]);

        $peca = Peca::where('tipo_peca', 'vestido')->firstOrFail();
        $foto = $peca->fotos()->firstOrFail();
        Storage::disk('public')->assertExists($foto->path);

        $trabalho = $peca->trabalho;
        $this->actingAs($user)->delete("/trabalhos/{$trabalho->id}");

        Storage::disk('public')->assertMissing($foto->path);
        $this->assertDatabaseMissing('fotos_peca', ['id' => $foto->id]);
    }

    public function test_inactive_client_does_not_appear_in_novo_trabalho_form(): void
    {
        $ativo = Client::factory()->create(['name' => 'Cliente Ativo', 'ativo' => true]);
        $inativo = Client::factory()->create(['name' => 'Cliente Inativo', 'ativo' => false]);

        $response = $this->actingAs($this->funcionario())->get(route('trabalhos.cadastrar_trabalho'));

        $response->assertSee('Cliente Ativo');
        $response->assertDontSee('Cliente Inativo');
    }

    public function test_can_create_trabalho_with_a_tipo_peca_cadastrado_dinamicamente(): void
    {
        // Regressão: tipo_peca não é mais uma lista fixa no código — a
        // validação (StoreTrabalhoRequest) precisa aceitar qualquer slug
        // cadastrado em tipos_peca, não só os 11 seedados originalmente.
        $user = $this->funcionario();
        $client = Client::factory()->create();
        $tipoServico = TipoServico::factory()->create();
        $tipoPeca = TipoPeca::factory()->create(['nome' => 'Colete', 'slug' => 'colete']);

        $response = $this->actingAs($user)->post('/trabalhos', [
            'client_id' => $client->id,
            'data_abertura' => now()->format('Y-m-d'),
            'data_entrega_prevista' => now()->addWeek()->format('Y-m-d'),
            'sinal_adiantamento' => 0,
            'forma_pagamento' => 'pix',
            'pecas' => [
                [
                    'tipo_peca' => $tipoPeca->slug,
                    'servicos' => [
                        ['tipo_servico_id' => $tipoServico->id, 'valor' => 80.00],
                    ],
                ],
            ],
        ]);

        $response->assertRedirect(route('trabalhos.index'));
        $this->assertDatabaseHas('pecas', ['tipo_peca' => 'colete']);
    }

    public function test_valor_total_is_always_recalculated_from_servicos(): void
    {
        // Regressão: valor_total nunca deve confiar em input do client — é
        // sempre a soma dos serviços de todas as peças, recalculada no servidor.
        $user = $this->funcionario();
        $client = Client::factory()->create();
        $tipoServico = TipoServico::factory()->create();

        $response = $this->actingAs($user)->post('/trabalhos', [
            'client_id' => $client->id,
            'data_abertura' => now()->format('Y-m-d'),
            'data_entrega_prevista' => now()->addWeek()->format('Y-m-d'),
            'sinal_adiantamento' => 0,
            'forma_pagamento' => 'pix',
            'valor_total' => 1.00, // mesmo se enviado, é ignorado — não está nas rules
            'pecas' => [
                [
                    'tipo_peca' => 'blusa',
                    'servicos' => [
                        ['tipo_servico_id' => $tipoServico->id, 'valor' => 100.00],
                        ['tipo_servico_id' => $tipoServico->id, 'valor' => 50.00],
                    ],
                ],
            ],
        ]);

        $response->assertRedirect(route('trabalhos.index'));
        $this->assertDatabaseHas('trabalhos', ['client_id' => $client->id, 'valor_total' => 150.00, 'valor_restante' => 150.00]);
    }

    public function test_cannot_create_trabalho_with_entrega_before_abertura(): void
    {
        $user = $this->funcionario();
        $client = Client::factory()->create();
        $tipoServico = TipoServico::factory()->create();

        $response = $this->actingAs($user)->post('/trabalhos', [
            'client_id' => $client->id,
            'data_abertura' => now()->format('Y-m-d'),
            'data_entrega_prevista' => now()->subWeek()->format('Y-m-d'),
            'forma_pagamento' => 'pix',
            'pecas' => $this->payloadPecas($tipoServico),
        ]);

        $response->assertSessionHasErrors('data_entrega_prevista');
    }

    public function test_show_page_displays_trabalho_com_pecas(): void
    {
        $user = $this->funcionario();
        $trabalho = Trabalho::factory()->create();
        $peca = Peca::factory()->create(['trabalho_id' => $trabalho->id]);
        Servico::factory()->create(['peca_id' => $peca->id]);

        $response = $this->actingAs($user)->get("/trabalhos/{$trabalho->id}");

        $response->assertOk();
        $response->assertSee($trabalho->numero_trabalho);
    }

    public function test_pdf_download_returns_a_pdf(): void
    {
        $user = $this->funcionario();
        $trabalho = Trabalho::factory()->create();

        $response = $this->actingAs($user)->get(route('trabalhos.pdf', $trabalho->id));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_authorized_user_can_update_trabalho_status(): void
    {
        $user = $this->funcionario();
        $trabalho = Trabalho::factory()->create(['status' => 'pronto']);

        $response = $this->actingAs($user)->patch("/trabalhos/{$trabalho->id}", [
            'status' => 'entregue',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('trabalhos', ['id' => $trabalho->id, 'status' => 'entregue']);
        $this->assertNotNull($trabalho->fresh()->data_finalizacao);
    }

    public function test_moving_to_em_producao_registers_data_producao_iniciada(): void
    {
        $user = $this->funcionario();
        $trabalho = Trabalho::factory()->create(['status' => 'recebido']);

        $response = $this->actingAs($user)->patch("/trabalhos/{$trabalho->id}", [
            'status' => 'em_producao',
        ]);

        $response->assertRedirect();
        $this->assertNotNull($trabalho->fresh()->data_producao_iniciada);
    }

    public function test_cancelling_a_trabalho_registers_data_cancelamento(): void
    {
        $user = $this->funcionario();
        $trabalho = Trabalho::factory()->create(['status' => 'recebido']);

        $response = $this->actingAs($user)->patch("/trabalhos/{$trabalho->id}", [
            'status' => 'cancelada',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('trabalhos', ['id' => $trabalho->id, 'status' => 'cancelada']);
        $this->assertNotNull($trabalho->fresh()->data_cancelamento);
    }

    public function test_cannot_change_status_of_entregue_or_cancelada_trabalho(): void
    {
        $user = $this->funcionario();
        $entregue = Trabalho::factory()->create(['status' => 'entregue']);
        $cancelada = Trabalho::factory()->create(['status' => 'cancelada']);

        $this->actingAs($user)->patch("/trabalhos/{$entregue->id}", ['status' => 'em_producao']);
        $this->actingAs($user)->patch("/trabalhos/{$cancelada->id}", ['status' => 'recebido']);

        $this->assertDatabaseHas('trabalhos', ['id' => $entregue->id, 'status' => 'entregue']);
        $this->assertDatabaseHas('trabalhos', ['id' => $cancelada->id, 'status' => 'cancelada']);
    }

    public function test_cannot_view_edit_form_of_entregue_trabalho(): void
    {
        $user = $this->funcionario();
        $trabalho = Trabalho::factory()->create(['status' => 'entregue']);

        $response = $this->actingAs($user)->get(route('trabalhos.editar_trabalho', $trabalho->id));

        $response->assertRedirect(route('trabalhos.index'));
        $response->assertSessionHas('error');
    }

    public function test_authorized_user_can_update_pecas_of_a_trabalho(): void
    {
        $user = $this->funcionario();
        $tipoServico = TipoServico::factory()->create();
        $trabalho = Trabalho::factory()->create(['status' => 'recebido', 'funcionario_id' => $user->id]);
        $peca = Peca::factory()->create(['trabalho_id' => $trabalho->id, 'tipo_peca' => 'vestido']);
        $servico = Servico::factory()->create(['peca_id' => $peca->id, 'tipo_servico_id' => $tipoServico->id, 'valor' => 100]);

        $response = $this->actingAs($user)->put("/trabalhos/{$trabalho->id}", [
            'client_id' => $trabalho->client_id,
            'data_abertura' => $trabalho->data_abertura->format('Y-m-d'),
            'data_entrega_prevista' => $trabalho->data_entrega_prevista->format('Y-m-d'),
            'status' => 'em_producao',
            'funcionario_id' => $user->id,
            'pecas' => [
                [
                    'id' => $peca->id,
                    'tipo_peca' => 'vestido',
                    'servicos' => [
                        ['id' => $servico->id, 'tipo_servico_id' => $tipoServico->id, 'valor' => 200],
                    ],
                ],
            ],
        ]);

        $response->assertRedirect(route('trabalhos.index'));
        $this->assertDatabaseHas('servicos', ['id' => $servico->id, 'valor' => 200]);
        $this->assertDatabaseHas('trabalhos', ['id' => $trabalho->id, 'valor_total' => 200]);
    }

    public function test_deleting_a_trabalho_removes_it_and_its_pecas(): void
    {
        $user = $this->funcionario();
        $trabalho = Trabalho::factory()->create();
        $peca = Peca::factory()->create(['trabalho_id' => $trabalho->id]);

        $response = $this->actingAs($user)->delete("/trabalhos/{$trabalho->id}");

        $response->assertRedirect(route('trabalhos.index'));
        $this->assertSoftDeleted('trabalhos', ['id' => $trabalho->id]);
        $this->assertSoftDeleted('pecas', ['id' => $peca->id]);
    }

    public function test_admin_can_reabrir_an_entregue_trabalho_back_to_pronto(): void
    {
        $trabalho = Trabalho::factory()->create(['status' => 'entregue', 'data_finalizacao' => now()]);

        $response = $this->actingAs($this->admin())->patch(route('trabalhos.reabrir', $trabalho->id));

        $response->assertRedirect();
        $this->assertDatabaseHas('trabalhos', ['id' => $trabalho->id, 'status' => 'pronto']);
        $this->assertNull($trabalho->fresh()->data_finalizacao);
    }

    public function test_admin_can_reabrir_a_cancelada_trabalho_back_to_recebido(): void
    {
        $trabalho = Trabalho::factory()->create(['status' => 'cancelada', 'data_cancelamento' => now()]);

        $response = $this->actingAs($this->admin())->patch(route('trabalhos.reabrir', $trabalho->id));

        $response->assertRedirect();
        $this->assertDatabaseHas('trabalhos', ['id' => $trabalho->id, 'status' => 'recebido']);
        $this->assertNull($trabalho->fresh()->data_cancelamento);
    }

    public function test_kanban_hides_entregue_trabalhos_older_than_60_dias(): void
    {
        // Regressão: sem esse corte, a coluna "Entregues" carrega e renderiza
        // todo trabalho já entregue desde o início do ateliê, pra sempre.
        $user = $this->funcionario();
        $antigo = Trabalho::factory()->create(['status' => 'entregue', 'data_finalizacao' => now()->subDays(90)]);
        $recente = Trabalho::factory()->create(['status' => 'entregue', 'data_finalizacao' => now()->subDays(10)]);

        $response = $this->actingAs($user)->get('/trabalhos');

        $response->assertOk();
        $response->assertDontSee($antigo->numero_trabalho);
        $response->assertSee($recente->numero_trabalho);
    }

    public function test_kanban_does_not_load_cancelada_trabalhos(): void
    {
        $user = $this->funcionario();
        $cancelado = Trabalho::factory()->create(['status' => 'cancelada']);

        $response = $this->actingAs($user)->get('/trabalhos');

        $response->assertOk();
        $response->assertDontSee($cancelado->numero_trabalho);
    }

    public function test_non_admin_cannot_reabrir_a_trabalho(): void
    {
        $trabalho = Trabalho::factory()->create(['status' => 'entregue']);

        $response = $this->actingAs($this->funcionario())->patch(route('trabalhos.reabrir', $trabalho->id));

        $response->assertForbidden();
        $this->assertDatabaseHas('trabalhos', ['id' => $trabalho->id, 'status' => 'entregue']);
    }

    public function test_guest_cannot_access_trabalhos(): void
    {
        $response = $this->get('/trabalhos');

        $response->assertRedirect(route('login'));
    }

    public function test_kanban_board_actually_renders_for_authorized_user(): void
    {
        $user = $this->funcionario();
        // Status travado em 'recebido': a factory sorteia status aleatório e,
        // se cair em 'entregue' sem data_finalizacao, o trabalho fica fora da
        // janela de 60 dias do Kanban e o assertSee abaixo falha por sorte.
        $trabalho = Trabalho::factory()->create(['status' => 'recebido']);

        $response = $this->actingAs($user)->get('/trabalhos');

        $response->assertOk();
        $response->assertDontSee('Você não tem permissão');
        $response->assertSee($trabalho->numero_trabalho);
    }

    public function test_kanban_card_actions_start_removed_from_tab_order(): void
    {
        // Regressão: os controles de ação do card (ver/editar/cancelar)
        // ficam escondidos só via max-w-0/opacity-0, não display:none —
        // sem tabindex="-1" continuavam focáveis por teclado mesmo invisíveis.
        $user = $this->funcionario();
        Trabalho::factory()->create(['status' => 'recebido']);

        $response = $this->actingAs($user)->get('/trabalhos');

        $response->assertOk();
        $response->assertSee('tabindex="-1"', false);
    }

    public function test_gerar_numero_trabalho_does_not_collide_with_soft_deleted_trabalho(): void
    {
        $trabalho = new Trabalho;
        $trabalho->numero_trabalho = $trabalho->gerarNumeroTrabalho();
        $trabalho->client_id = Client::factory()->create()->id;
        $trabalho->funcionario_id = $this->funcionario()->id;
        $trabalho->data_abertura = now();
        $trabalho->data_entrega_prevista = now()->addWeek();
        $trabalho->status = 'recebido';
        $trabalho->valor_total = 100;
        $trabalho->valor_restante = 100;
        $trabalho->save();

        $primeiroNumero = $trabalho->numero_trabalho;
        $trabalho->delete();

        $segundoNumero = (new Trabalho)->gerarNumeroTrabalho();

        $this->assertNotEquals($primeiroNumero, $segundoNumero);
    }

    public function test_gerar_numero_trabalho_ignores_numero_fora_do_padrao(): void
    {
        Trabalho::factory()->create(['numero_trabalho' => 'TR9999999999']);

        $numero = (new Trabalho)->gerarNumeroTrabalho();

        $this->assertMatchesRegularExpression('/^TR\d{4}\d{2}001$/', $numero);
    }
}
