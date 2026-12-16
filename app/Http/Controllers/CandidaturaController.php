<?php

namespace App\Http\Controllers;

use App\Enums\Etapa;
use App\Enums\TipoCompromisso;
use App\Models\Candidatura;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * UC02 — Acompanhar candidatura (caso de uso principal, incremento 1).
 */
class CandidaturaController extends Controller
{
    /** Passos 1 e 2: lista os processos em aberto, o compromisso mais próximo primeiro. */
    public function index(): View
    {
        $candidaturas = Candidatura::abertas()
            ->with(['vaga', 'compromissos'])
            ->get()
            // RF04.3: compromisso mais próximo primeiro; sem compromisso, envio mais recente primeiro.
            ->sortBy([
                fn (Candidatura $a, Candidatura $b) => ($a->proximoCompromisso()?->data_hora->timestamp ?? PHP_INT_MAX)
                    <=> ($b->proximoCompromisso()?->data_hora->timestamp ?? PHP_INT_MAX),
                fn (Candidatura $a, Candidatura $b) => [$b->data_envio->timestamp, $b->id] <=> [$a->data_envio->timestamp, $a->id],
            ])
            ->values();

        return view('candidaturas.index', ['candidaturas' => $candidaturas]);
    }

    /** Passos 3 e 4: etapa atual, compromissos e histórico de etapas. */
    public function show(Candidatura $candidatura): View
    {
        $candidatura->load(['vaga', 'compromissos', 'mudancas']);

        return view('candidaturas.show', [
            'candidatura' => $candidatura,
            'etapas' => Etapa::cases(),
            'tipos' => TipoCompromisso::cases(),
        ]);
    }

    /** Passos 5 e 6: registra a nova etapa. */
    public function atualizarEtapa(Request $request, Candidatura $candidatura): RedirectResponse
    {
        $dados = $request->validate([
            'etapa' => ['required', Rule::enum(Etapa::class)],
        ]);

        $etapa = Etapa::from($dados['etapa']);
        $candidatura->atualizarEtapa($etapa);

        // Extensão 6a: etapa final tira a candidatura da lista de processos em aberto.
        if ($etapa->ehFinal()) {
            return redirect()->route('candidaturas.index')
                ->with('status', "Candidatura em {$candidatura->vaga->empresa} encerrada como \"{$etapa->value}\".");
        }

        return redirect()->route('candidaturas.show', $candidatura)
            ->with('status', "Etapa atualizada para \"{$etapa->value}\".");
    }

    /** Passos 7 e 8: agenda teste ou entrevista e programa os lembretes. */
    public function agendar(Request $request, Candidatura $candidatura): RedirectResponse
    {
        $dados = $request->validate([
            'tipo' => ['required', Rule::enum(TipoCompromisso::class)],
            // Extensão 7a: data no passado é recusada.
            'data_hora' => ['required', 'date', 'after:now'],
            'observacao' => ['nullable', 'string', 'max:255'],
        ], [
            'data_hora.after' => 'A data do compromisso precisa estar no futuro.',
        ]);

        $candidatura->agendar(
            TipoCompromisso::from($dados['tipo']),
            Carbon::parse($dados['data_hora']),
            $dados['observacao'] ?? null,
        );

        return redirect()->route('candidaturas.show', $candidatura)
            ->with('status', 'Compromisso agendado. Você será lembrado 24 h e 1 h antes.');
    }
}
