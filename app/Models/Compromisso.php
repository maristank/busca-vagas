<?php

namespace App\Models;

use App\Enums\TipoCompromisso;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Compromisso extends Model
{
    protected $table = 'compromissos';

    protected $fillable = ['candidatura_id', 'tipo', 'data_hora', 'observacao'];

    protected function casts(): array
    {
        return [
            'tipo' => TipoCompromisso::class,
            'data_hora' => 'datetime',
        ];
    }

    public function candidatura(): BelongsTo
    {
        return $this->belongsTo(Candidatura::class);
    }

    public function lembretes(): HasMany
    {
        return $this->hasMany(Lembrete::class)->orderBy('momento');
    }
}
