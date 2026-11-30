<?php

namespace App\Models;

use App\Enums\Etapa;
use App\Enums\TipoCompromisso;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Candidatura extends Model
{
    protected $table = 'candidaturas';

    protected $fillable = ['vaga_id', 'data_envio', 'etapa_atual'];

    protected function casts(): array
    {
        return [
            'data_envio' => 'date',
            'etapa_atual' => Etapa::class,
        ];
    }

    public function vaga(): BelongsTo
    {
        return $this->belongsTo(Vaga::class);
    }

    public function mudancas(): HasMany
    {
        return $this->hasMany(MudancaDeEtapa::class)->orderBy('data');
    }

    public function compromissos(): HasMany
    {
        return $this->hasMany(Compromisso::class)->orderBy('data_hora');
    }

    /** Processos sem etapa final (RF04). */
    public function scopeAbertas(Builder $query): Builder
    {
        return $query->whereIn('etapa_atual', Etapa::abertas());
    }

    public function emAberto(): bool
    {
        return ! $this->etapa_atual->ehFinal();
    }

    public function proximoCompromisso(): ?Compromisso
    {
        return $this->compromissos->first(fn (Compromisso $c) => $c->data_hora->isFuture());
    }

    /** UC02, passos 5 e 6: registra a nova etapa com a data da mudança (RF03, RF11). */
    public function atualizarEtapa(Etapa $etapa): void
    {
        DB::transaction(function () use ($etapa) {
            $this->update(['etapa_atual' => $etapa]);
            $this->mudancas()->create(['etapa' => $etapa, 'data' => now()]);
        });
    }

    /** UC02, passos 7 e 8: salva o compromisso e programa os lembretes de 24 h e 1 h (RF05, RF06.1). */
    public function agendar(TipoCompromisso $tipo, Carbon $dataHora, ?string $observacao = null): Compromisso
    {
        return DB::transaction(function () use ($tipo, $dataHora, $observacao) {
            $compromisso = $this->compromissos()->create([
                'tipo' => $tipo,
                'data_hora' => $dataHora,
                'observacao' => $observacao,
            ]);

            foreach (['24 h' => 24, '1 h' => 1] as $rotulo => $horas) {
                $momento = $dataHora->copy()->subHours($horas);

                // Compromisso marcado em cima da hora: um lembrete cujo momento já passou não é criado.
                if ($momento->isPast()) {
                    continue;
                }

                $compromisso->lembretes()->create([
                    'momento' => $momento,
                    'antecedencia' => $rotulo,
                ]);
            }

            // Extensão 8a: agendar uma entrevista muda a etapa para "Entrevista".
            if ($tipo === TipoCompromisso::Entrevista && $this->etapa_atual !== Etapa::Entrevista) {
                $this->atualizarEtapa(Etapa::Entrevista);
            }

            return $compromisso;
        });
    }
}
