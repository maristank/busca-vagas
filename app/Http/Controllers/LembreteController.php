<?php

namespace App\Http\Controllers;

use App\Models\Lembrete;
use Illuminate\Http\JsonResponse;

/**
 * UC02, passo 9 (RF06): a página consulta esta rota a cada 60 segundos (RNF03)
 * e mostra cada lembrete como aviso interno e notificação do navegador (RF06.3, M04).
 */
class LembreteController extends Controller
{
    public function pendentes(): JsonResponse
    {
        $lembretes = Lembrete::vencidos()
            ->with('compromisso.candidatura.vaga')
            ->orderBy('momento')
            ->get();

        $resposta = $lembretes->map(function (Lembrete $l) {
            $compromisso = $l->compromisso;

            return [
                'id' => $l->id,
                'empresa' => $compromisso->candidatura->vaga->empresa,
                'cargo' => $compromisso->candidatura->vaga->cargo,
                'tipo' => $compromisso->tipo->value,
                'data_hora' => $compromisso->data_hora->format('d/m/Y \à\s H:i'),
                'antecedencia' => $l->antecedencia,
                'observacao' => $compromisso->observacao, // RF06.2
                // Extensão 9b: o sistema estava fechado no horário do lembrete.
                'atrasado' => $l->momento->lt(now()->subMinutes(2)),
                'url' => route('candidaturas.show', $compromisso->candidatura_id),
            ];
        });

        Lembrete::whereKey($lembretes->modelKeys())->update(['exibido' => true]);

        return response()->json($resposta);
    }
}
