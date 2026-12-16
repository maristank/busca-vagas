<?php

namespace Tests\Feature;

use App\Enums\Etapa;
use App\Models\Candidatura;
use App\Models\Lembrete;
use App\Models\Vaga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Fluxo normal do UC02 — Acompanhar candidatura. */
class AcompanharCandidaturaTest extends TestCase
{
    use RefreshDatabase;

    private function candidatura(string $empresa, Etapa $etapa = Etapa::Inscrito): Candidatura
    {
        $vaga = Vaga::create(['empresa' => $empresa, 'cargo' => 'Estágio']);

        $c = Candidatura::create(['vaga_id' => $vaga->id, 'data_envio' => now(), 'etapa_atual' => $etapa]);
        $c->mudancas()->create(['etapa' => $etapa, 'data' => now()]);

        return $c;
    }

    public function test_lista_mostra_so_processos_em_aberto(): void
    {
        $this->candidatura('Alfa');
        $this->candidatura('Beta', Etapa::Recusado);

        $this->get('/')->assertOk()->assertSee('Alfa')->assertDontSee('Beta');
    }

    public function test_lista_ordena_pelo_compromisso_mais_proximo(): void
    {
        $this->candidatura('Sem compromisso');
        $this->candidatura('Longe')->agendar(\App\Enums\TipoCompromisso::Teste, now()->addDays(5));
        $this->candidatura('Perto')->agendar(\App\Enums\TipoCompromisso::Teste, now()->addDay());

        $this->get('/')->assertSeeInOrder(['Perto', 'Longe', 'Sem compromisso']);
    }

    public function test_sem_compromisso_ordena_pelo_envio_mais_recente(): void
    {
        $antiga = $this->candidatura('Antiga');
        $antiga->update(['data_envio' => now()->subDays(10)]);
        $this->candidatura('Recente');

        $this->get('/')->assertSeeInOrder(['Recente', 'Antiga']);
    }

    public function test_lembrete_mostra_a_observacao(): void
    {
        $this->candidatura('Alfa')->agendar(\App\Enums\TipoCompromisso::Teste, now()->addMinutes(61), 'Link no e-mail');
        $this->travel(90)->seconds();

        $this->assertSame('Link no e-mail', $this->getJson('/lembretes/pendentes')->json('0.observacao'));
    }

    public function test_atualizar_etapa_registra_historico(): void
    {
        $c = $this->candidatura('Alfa');

        $this->post("/candidaturas/{$c->id}/etapa", ['etapa' => 'Teste'])->assertRedirect("/candidaturas/{$c->id}");

        $this->assertSame(Etapa::Teste, $c->fresh()->etapa_atual);
        $this->assertSame(2, $c->mudancas()->count());
    }

    public function test_etapa_final_tira_da_lista(): void
    {
        $c = $this->candidatura('Alfa');

        $this->post("/candidaturas/{$c->id}/etapa", ['etapa' => 'Desisti'])->assertRedirect('/');
        $this->get('/')->assertSee('Nenhum processo em aberto');
    }

    public function test_agendar_cria_compromisso_e_dois_lembretes(): void
    {
        $c = $this->candidatura('Alfa');
        $quando = now()->addDays(2)->startOfMinute();

        $this->post("/candidaturas/{$c->id}/compromissos", [
            'tipo' => 'Teste',
            'data_hora' => $quando->format('Y-m-d\TH:i'),
            'observacao' => 'Teste online',
        ])->assertRedirect("/candidaturas/{$c->id}");

        $compromisso = $c->compromissos()->first();
        $this->assertNotNull($compromisso);
        $this->assertEquals(['24 h', '1 h'], $compromisso->lembretes->pluck('antecedencia')->all());
        $this->assertTrue($compromisso->lembretes->first()->momento->eq($quando->copy()->subDay()));
    }

    public function test_agendar_entrevista_muda_etapa(): void
    {
        $c = $this->candidatura('Alfa');

        $this->post("/candidaturas/{$c->id}/compromissos", [
            'tipo' => 'Entrevista',
            'data_hora' => now()->addDays(3)->format('Y-m-d\TH:i'),
        ]);

        $this->assertSame(Etapa::Entrevista, $c->fresh()->etapa_atual);
    }

    public function test_data_no_passado_e_recusada(): void
    {
        $c = $this->candidatura('Alfa');

        $this->post("/candidaturas/{$c->id}/compromissos", [
            'tipo' => 'Teste',
            'data_hora' => now()->subHour()->format('Y-m-d\TH:i'),
        ])->assertSessionHasErrors('data_hora');

        $this->assertSame(0, $c->compromissos()->count());
    }

    public function test_lembrete_vencido_aparece_uma_vez(): void
    {
        $c = $this->candidatura('Alfa');
        $c->agendar(\App\Enums\TipoCompromisso::Entrevista, now()->addMinutes(61));

        // Só o lembrete de 1 h é criado: o de 24 h já estaria no passado.
        $this->assertSame(1, Lembrete::count());
        $this->getJson('/lembretes/pendentes')->assertOk()->assertExactJson([]);

        $this->travel(90)->seconds();

        $primeira = $this->getJson('/lembretes/pendentes')->assertOk()->json();
        $this->assertCount(1, $primeira);
        $this->assertSame('Alfa', $primeira[0]['empresa']);
        $this->assertSame('1 h', $primeira[0]['antecedencia']);
        $this->assertFalse($primeira[0]['atrasado']);

        $this->getJson('/lembretes/pendentes')->assertOk()->assertExactJson([]);
        $this->assertSame(0, Lembrete::where('exibido', false)->count());
    }

    public function test_2a_sem_processos_oferece_registrar_candidatura(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Nenhum processo em aberto')
            ->assertSee(route('vagas.create'), false);
    }

    public function test_9b_lembrete_com_sistema_fechado_aparece_atrasado(): void
    {
        $c = $this->candidatura('Alfa');
        $c->agendar(\App\Enums\TipoCompromisso::Teste, now()->addMinutes(61));

        // O sistema ficou fechado: a consulta só acontece 30 min depois do horário do lembrete.
        $this->travel(31)->minutes();

        $lista = $this->getJson('/lembretes/pendentes')->assertOk()->json();
        $this->assertCount(1, $lista);
        $this->assertTrue($lista[0]['atrasado']);
    }
}
