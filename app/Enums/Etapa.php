<?php

namespace App\Enums;

/**
 * Etapa do processo seletivo (glossário da Etapa 2; máquina de estados da Etapa 3).
 */
enum Etapa: string
{
    case Inscrito = 'Inscrito';
    case Teste = 'Teste';
    case Entrevista = 'Entrevista';
    case Aprovado = 'Aprovado';
    case Recusado = 'Recusado';
    case Desisti = 'Desisti';

    /** Etapas finais tiram a candidatura da lista de processos em aberto (RF04). */
    public function ehFinal(): bool
    {
        return in_array($this, [self::Aprovado, self::Recusado, self::Desisti], true);
    }

    /** @return list<string> */
    public static function abertas(): array
    {
        return [self::Inscrito->value, self::Teste->value, self::Entrevista->value];
    }
}
