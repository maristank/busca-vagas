<?php

namespace App\Models;

use App\Enums\Etapa;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MudancaDeEtapa extends Model
{
    protected $table = 'mudancas_de_etapa';

    public $timestamps = false;

    protected $fillable = ['candidatura_id', 'etapa', 'data'];

    protected function casts(): array
    {
        return [
            'etapa' => Etapa::class,
            'data' => 'datetime',
        ];
    }

    public function candidatura(): BelongsTo
    {
        return $this->belongsTo(Candidatura::class);
    }
}
