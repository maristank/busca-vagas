@extends('layout')

@section('titulo', 'Processos em aberto · BuscaVagas')

@section('conteudo')
    <h1>Processos em aberto</h1>
    <p class="sub">{{ $candidaturas->count() }} {{ $candidaturas->count() === 1 ? 'candidatura' : 'candidaturas' }} sem resultado final, ordenadas pelo compromisso mais próximo.</p>

    @forelse ($candidaturas as $candidatura)
        @php($proximo = $candidatura->proximoCompromisso())
        <a class="cartao" href="{{ route('candidaturas.show', $candidatura) }}">
            <div class="linha">
                <div>
                    <div class="empresa">{{ $candidatura->vaga->empresa }}</div>
                    <div class="muted">{{ $candidatura->vaga->cargo }}</div>
                </div>
                <span class="etapa etapa-{{ $candidatura->etapa_atual->value }}">{{ $candidatura->etapa_atual->value }}</span>
            </div>
            <div class="muted" style="margin-top:10px">
                @if ($proximo)
                    Próximo: <strong>{{ $proximo->tipo->value }}</strong> em {{ $proximo->data_hora->format('d/m/Y \à\s H:i') }}
                @else
                    Nenhum compromisso agendado · inscrito em {{ $candidatura->data_envio->format('d/m/Y') }}
                @endif
            </div>
        </a>
    @empty
        {{-- Extensão 2a --}}
        <div class="cartao">
            <strong>Nenhum processo em aberto.</strong>
            <p class="muted">Registre uma candidatura para começar a acompanhar.</p>
            <a class="botao" href="{{ route('vagas.create') }}">Registrar candidatura</a>
        </div>
    @endforelse
@endsection
