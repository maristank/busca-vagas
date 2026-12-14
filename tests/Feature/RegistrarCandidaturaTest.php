<?php

namespace Tests\Feature;

use App\Enums\Etapa;
use App\Models\Candidatura;
use App\Models\Vaga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** UC01 — Registrar candidatura: fluxo normal e extensões. */
class RegistrarCandidaturaTest extends TestCase
{
    use RefreshDatabase;

    private function dadosVaga(array $extra = []): array
    {
        return array_merge([
            'empresa' => 'Kappa Engenharia',
            'cargo' => 'Estágio em Projetos',
            'salario' => '1500.00',
            'horario' => '30 h semanais',
            'localizacao' => 'Ouro Preto, MG',
            'origem' => 'LinkedIn',
            'link' => 'https://exemplo.com/vaga',
            'prazo_inscricao' => now()->addDays(5)->toDateString(),
        ], $extra);
    }

    public function test_formulario_de_vaga_abre(): void
    {
        $this->get('/vagas/nova')->assertOk()->assertSee('Cadastrar vaga');
    }

    public function test_fluxo_normal_cria_vaga_e_candidatura_inscrito(): void
    {
        $this->post('/vagas', $this->dadosVaga(['candidatou' => '1', 'data_envio' => now()->toDateString()]))
            ->assertRedirect('/');

        $vaga = Vaga::firstOrFail();
        $this->assertSame('Kappa Engenharia', $vaga->empresa);
        $this->assertSame(Etapa::Inscrito, $vaga->candidatura->etapa_atual);
        $this->assertSame(1, $vaga->candidatura->mudancas()->count());

        $this->get('/')->assertSee('Kappa Engenharia');
    }

    public function test_4a_empresa_ou_cargo_em_branco_nao_salva(): void
    {
        $this->post('/vagas', $this->dadosVaga(['empresa' => '', 'cargo' => '']))
            ->assertSessionHasErrors(['empresa', 'cargo']);

        $this->assertSame(0, Vaga::count());
    }

    public function test_4b_prazo_no_passado_e_recusado(): void
    {
        $this->post('/vagas', $this->dadosVaga(['prazo_inscricao' => now()->subDay()->toDateString()]))
            ->assertSessionHasErrors('prazo_inscricao');

        $this->assertSame(0, Vaga::count());
    }

    public function test_5a_vaga_salva_sem_candidatura(): void
    {
        $this->post('/vagas', $this->dadosVaga())->assertRedirect('/vagas');

        $this->assertSame(1, Vaga::count());
        $this->assertSame(0, Candidatura::count());
        $this->get('/vagas')->assertSee('Kappa Engenharia')->assertSee('Registrar candidatura');
    }

    public function test_registra_candidatura_depois_para_vaga_salva(): void
    {
        $vaga = Vaga::create(['empresa' => 'Zeta', 'cargo' => 'Estágio']);

        $this->post("/vagas/{$vaga->id}/candidatura", ['data_envio' => now()->toDateString()])
            ->assertRedirect('/');

        $this->assertSame(Etapa::Inscrito, $vaga->fresh()->candidatura->etapa_atual);
    }

    public function test_6a_segunda_candidatura_para_mesma_vaga_e_bloqueada(): void
    {
        $vaga = Vaga::create(['empresa' => 'Zeta', 'cargo' => 'Estágio']);
        Candidatura::registrar($vaga, now());

        $this->post("/vagas/{$vaga->id}/candidatura", ['data_envio' => now()->toDateString()])
            ->assertSessionHasErrors('vaga');

        $this->assertSame(1, Candidatura::count());
    }

    public function test_data_de_envio_no_futuro_e_recusada(): void
    {
        $this->post('/vagas', $this->dadosVaga(['candidatou' => '1', 'data_envio' => now()->addDay()->toDateString()]))
            ->assertSessionHasErrors('data_envio');

        $this->assertSame(0, Vaga::count());
    }

    public function test_mensagens_de_validacao_em_portugues(): void
    {
        $this->post('/vagas', $this->dadosVaga(['empresa' => str_repeat('a', 121)]))
            ->assertSessionHasErrors(['empresa' => 'O campo empresa deve ter no máximo 120 caracteres.']);
    }
}
