<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lembrete extends Model
{
    protected $table = 'lembretes';

    public $timestamps = false;

    protected $fillable = ['compromisso_id', 'momento', 'antecedencia', 'exibido'];

    protected function casts(): array
    {
        return [
            'momento' => 'datetime',
            'exibido' => 'boolean',
        ];
    }

    public function compromisso(): BelongsTo
    {
        return $this->belongsTo(Compromisso::class);
    }

    /** Lembretes cujo momento já chegou e que ainda não foram mostrados (UC02, passo 9). */
    public function scopeVencidos(Builder $query): Builder
    {
        return $query->where('exibido', false)->where('momento', '<=', now());
    }
}
