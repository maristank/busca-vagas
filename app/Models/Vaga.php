<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Vaga extends Model
{
    protected $table = 'vagas';

    protected $fillable = [
        'empresa', 'cargo', 'salario', 'horario', 'localizacao', 'origem', 'link', 'prazo_inscricao',
    ];

    protected function casts(): array
    {
        return [
            'salario' => 'decimal:2',
            'prazo_inscricao' => 'date',
        ];
    }

    public function candidatura(): HasOne
    {
        return $this->hasOne(Candidatura::class);
    }
}
