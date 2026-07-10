<?php

namespace Tests\Feature;

use App\Models\Peca;
use App\Models\Trabalho;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PecaTest extends TestCase
{
    use RefreshDatabase;

    public function test_tipo_peca_label_usa_descricao_quando_tipo_e_outro(): void
    {
        $peca = Peca::factory()->create([
            'tipo_peca' => 'outro',
            'descricao_outro_peca' => 'Manta de bebê',
        ]);

        $this->assertSame('Manta de bebê', $peca->tipo_peca_label);
    }

    public function test_tipo_peca_label_cai_para_outro_quando_descricao_vazia(): void
    {
        $peca = Peca::factory()->create([
            'tipo_peca' => 'outro',
            'descricao_outro_peca' => null,
        ]);

        $this->assertSame('Outro', $peca->tipo_peca_label);
    }

    public function test_tipo_peca_label_vem_do_nome_cadastrado_em_tipos_peca(): void
    {
        $peca = Peca::factory()->create(['tipo_peca' => 'vestido']);

        $this->assertSame('Vestido', $peca->tipo_peca_label);
    }

    public function test_tipo_peca_label_cai_para_o_slug_bruto_se_o_tipo_nao_existir_mais(): void
    {
        // Regressão: tipo_peca não tem FK de verdade no banco (é validado só
        // na camada de aplicação) — se um valor órfão chegar até aqui de
        // alguma forma, o label não pode quebrar, só degrada pro slug cru.
        $peca = Peca::factory()->create(['tipo_peca' => 'slug-que-nao-existe']);

        $this->assertSame('slug-que-nao-existe', $peca->tipo_peca_label);
    }

    public function test_ilustracao_retorna_url_quando_arquivo_existe(): void
    {
        $peca = Peca::factory()->create(['tipo_peca' => 'vestido']);

        $this->assertNotNull($peca->ilustracao);
        $this->assertStringContainsString('img/pecas/vestido.png', $peca->ilustracao);
    }

    public function test_ilustracao_retorna_null_quando_tipo_nao_tem_arquivo(): void
    {
        // Tipo cadastrado dinamicamente, sem ninguém ter subido uma
        // ilustração pra ele ainda — não pode tentar carregar uma imagem
        // quebrada, precisa cair no ícone de fallback (null aqui).
        $peca = Peca::factory()->create(['tipo_peca' => 'colete-sem-ilustracao']);

        $this->assertNull($peca->ilustracao);
    }

    public function test_peca_pertence_a_um_trabalho(): void
    {
        $trabalho = Trabalho::factory()->create();
        $peca = Peca::factory()->create(['trabalho_id' => $trabalho->id]);

        $this->assertTrue($peca->trabalho->is($trabalho));
    }
}
