<?php

namespace Database\Seeders;

use App\Enums\Etapa;
use App\Enums\TipoCompromisso;
use App\Models\Candidatura;
use App\Models\Vaga;
use Illuminate\Database\Seeder;

/**
 * Dados fictícios para demonstração (RNF05). Empresas e vagas são inventadas.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $vagas = [
            ['empresa' => 'Alfa Energia', 'cargo' => 'Estágio em Engenharia Elétrica', 'salario' => 1500, 'horario' => '30 h semanais', 'localizacao' => 'Ouro Preto, MG', 'origem' => 'LinkedIn', 'etapas' => [Etapa::Inscrito, Etapa::Teste], 'compromisso' => [TipoCompromisso::Teste, '+2 days 14:00', 'Teste online de lógica, cerca de 50 min']],
            ['empresa' => 'Beta Automação', 'cargo' => 'Estágio em Eletrônica', 'salario' => 1300, 'horario' => '6 h por dia', 'localizacao' => 'Belo Horizonte, MG', 'origem' => 'Gupy', 'etapas' => [Etapa::Inscrito, Etapa::Teste, Etapa::Entrevista], 'compromisso' => [TipoCompromisso::Entrevista, '+5 days 10:30', 'Entrevista por vídeo com o RH']],
            ['empresa' => 'Gama Eletrônica', 'cargo' => 'Estágio em Manutenção', 'salario' => 1200, 'horario' => '20 h semanais', 'localizacao' => 'João Monlevade, MG', 'origem' => 'Grupo de WhatsApp', 'etapas' => [Etapa::Inscrito], 'compromisso' => null],
            ['empresa' => 'Delta Sistemas', 'cargo' => 'Estágio em Sistemas Embarcados', 'salario' => null, 'horario' => 'A combinar', 'localizacao' => 'Remoto', 'origem' => 'Indeed', 'etapas' => [Etapa::Inscrito], 'compromisso' => null],
            ['empresa' => 'Ômega Indústria', 'cargo' => 'Estágio em Projetos Elétricos', 'salario' => 1400, 'horario' => '30 h semanais', 'localizacao' => 'Itabirito, MG', 'origem' => 'LinkedIn', 'etapas' => [Etapa::Inscrito, Etapa::Teste, Etapa::Recusado], 'compromisso' => null],
            ['empresa' => 'Sigma Eletrotécnica', 'cargo' => 'Estágio em Instalações Elétricas', 'salario' => 1350, 'horario' => '25 h semanais', 'localizacao' => 'Mariana, MG', 'origem' => 'Site da empresa', 'etapas' => [Etapa::Inscrito, Etapa::Teste], 'compromisso' => [TipoCompromisso::Teste, '+3 days 09:00', 'Prova técnica de circuitos']],
	];

        foreach ($vagas as $i => $dados) {
            $vaga = Vaga::create([
                'empresa' => $dados['empresa'],
                'cargo' => $dados['cargo'],
                'salario' => $dados['salario'],
                'horario' => $dados['horario'],
                'localizacao' => $dados['localizacao'],
                'origem' => $dados['origem'],
                'link' => 'https://exemplo.com/vagas/' . ($i + 1),
                'prazo_inscricao' => now()->addDays(10 + $i),
            ]);

            $inicio = now()->subDays(20 - 3 * $i);
            $candidatura = Candidatura::create([
                'vaga_id' => $vaga->id,
                'data_envio' => $inicio,
                'etapa_atual' => end($dados['etapas']),
            ]);

            foreach ($dados['etapas'] as $j => $etapa) {
                $candidatura->mudancas()->create(['etapa' => $etapa, 'data' => $inicio->copy()->addDays(4 * $j)]);
            }

            if ($dados['compromisso']) {
                [$tipo, $quando, $obs] = $dados['compromisso'];
                $candidatura->agendar($tipo, now()->modify($quando), $obs);
            }
        }

        // Vagas salvas sem candidatura (UC01, extensão 5a), para testar o registro posterior.
        Vaga::create(['empresa' => 'Zeta Robótica', 'cargo' => 'Estágio em Automação Industrial', 'salario' => 1600, 'horario' => '30 h semanais', 'localizacao' => 'Contagem, MG', 'origem' => 'LinkedIn', 'link' => 'https://exemplo.com/vagas/7', 'prazo_inscricao' => now()->addDays(6)]);
        Vaga::create(['empresa' => 'Theta Solar', 'cargo' => 'Estágio em Energia Fotovoltaica', 'salario' => null, 'horario' => '20 h semanais', 'localizacao' => 'Remoto', 'origem' => 'Indicação', 'link' => null, 'prazo_inscricao' => now()->addDays(15)]);
    }
}
