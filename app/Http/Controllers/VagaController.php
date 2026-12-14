<?php

namespace App\Http\Controllers;

use App\Enums\Etapa;
use App\Models\Candidatura;
use App\Models\Vaga;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * UC01 — Registrar candidatura (incremento 2, Etapa 4).
 */
class VagaController extends Controller
{
    /** Vagas cadastradas, com ou sem candidatura (extensão 5a deixa vagas sem candidatura). */
    public function index(): View
    {
        $vagas = Vaga::with('candidatura')->latest('id')->get();

        return view('vagas.index', ['vagas' => $vagas]);
    }

    /** Passos 1 e 2: o sistema pede os dados da vaga. */
    public function create(): View
    {
        return view('vagas.create');
    }

    /** Passos 3 a 6: valida e salva a vaga e, se houve envio, cria a candidatura. */
    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            // Extensão 4a: empresa ou cargo em branco.
            'empresa' => ['required', 'string', 'max:120'],
            'cargo' => ['required', 'string', 'max:120'],
            'salario' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'horario' => ['nullable', 'string', 'max:120'],
            'localizacao' => ['nullable', 'string', 'max:120'],
            'origem' => ['nullable', 'string', 'max:120'],
            'link' => ['nullable', 'url', 'max:255'],
            // Extensão 4b: prazo de inscrição no passado.
            'prazo_inscricao' => ['nullable', 'date', 'after_or_equal:today'],
            // Passo 5 e extensão 5a: candidatou-se ou não.
            'candidatou' => ['nullable', 'boolean'],
            'data_envio' => ['nullable', 'required_if:candidatou,1', 'date', 'before_or_equal:today'],
        ], $this->mensagens());

        $candidatou = $request->boolean('candidatou');

        $vaga = DB::transaction(function () use ($dados, $candidatou) {
            $vaga = Vaga::create(collect($dados)->except(['candidatou', 'data_envio'])->all());

            if ($candidatou) {
                Candidatura::registrar($vaga, Carbon::parse($dados['data_envio']));
            }

            return $vaga;
        });

        if ($candidatou) {
            return redirect()->route('candidaturas.index')
                ->with('status', "Candidatura em {$vaga->empresa} registrada com a etapa \"Inscrito\".");
        }

        // Extensão 5a: a vaga fica salva sem candidatura.
        return redirect()->route('vagas.index')
            ->with('status', "Vaga em {$vaga->empresa} salva. Quando se candidatar, registre a candidatura nesta lista.");
    }

    /** Passos 5 e 6 para uma vaga já salva: o estudante informa que se candidatou. */
    public function candidatar(Request $request, Vaga $vaga): RedirectResponse
    {
        // Extensão 6a: já existe candidatura para essa vaga.
        if ($vaga->candidatura()->exists()) {
            return redirect()->route('vagas.index')
                ->withErrors(['vaga' => "Já existe uma candidatura para a vaga em {$vaga->empresa}."]);
        }

        $dados = $request->validate([
            'data_envio' => ['required', 'date', 'before_or_equal:today'],
        ], $this->mensagens());

        Candidatura::registrar($vaga, Carbon::parse($dados['data_envio']));

        return redirect()->route('candidaturas.index')
            ->with('status', "Candidatura em {$vaga->empresa} registrada com a etapa \"Inscrito\".");
    }

    /** @return array<string, string> */
    private function mensagens(): array
    {
        return [
            'empresa.required' => 'Informe a empresa.',
            'cargo.required' => 'Informe o cargo.',
            'salario.numeric' => 'O salário deve ser um número, por exemplo 1500.00.',
            'salario.min' => 'O salário não pode ser negativo.',
            'link.url' => 'O link precisa ser um endereço completo, começando com http:// ou https://.',
            'prazo_inscricao.after_or_equal' => 'O prazo de inscrição não pode estar no passado.',
            'data_envio.required_if' => 'Informe a data de envio da candidatura.',
            'data_envio.required' => 'Informe a data de envio da candidatura.',
            'data_envio.before_or_equal' => 'A data de envio não pode estar no futuro.',
        ];
    }
}
