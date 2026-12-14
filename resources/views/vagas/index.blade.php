@extends('layout')

@section('titulo', 'Vagas · BuscaVagas')

@section('conteudo')
    <div class="linha">
        <div>
            <h1>Vagas</h1>
            <p class="sub">{{ $vagas->count() }} {{ $vagas->count() === 1 ? 'vaga cadastrada' : 'vagas cadastradas' }}, as mais recentes primeiro.</p>
        </div>
        <a class="botao" style="margin-top:0" href="{{ route('vagas.create') }}">+ Cadastrar vaga</a>
    </div>

    @forelse ($vagas as $vaga)
        <div class="cartao">
            <div class="linha">
                <div>
                    <div class="empresa">{{ $vaga->empresa }}</div>
                    <div class="muted">{{ $vaga->cargo }}@if ($vaga->localizacao) · {{ $vaga->localizacao }}@endif</div>
                    @if ($vaga->prazo_inscricao)
                        <div class="muted">Inscrições até {{ $vaga->prazo_inscricao->format('d/m/Y') }}</div>
                    @endif
                </div>
                @if ($vaga->candidatura)
                    <div style="text-align:right">
                        <span class="etapa etapa-{{ $vaga->candidatura->etapa_atual->value }}">{{ $vaga->candidatura->etapa_atual->value }}</span><br>
                        <a href="{{ route('candidaturas.show', $vaga->candidatura) }}" class="muted">ver candidatura</a>
                    </div>
                @else
                    {{-- UC01, passos 5 e 6 para uma vaga salva sem candidatura (extensão 5a) --}}
                    <form method="POST" action="{{ route('vagas.candidatar', $vaga) }}" class="form-linha">
                        @csrf
                        <label for="envio-{{ $vaga->id }}" class="muted" style="margin:0">Enviei em</label>
                        <input id="envio-{{ $vaga->id }}" name="data_envio" type="date" max="{{ now()->toDateString() }}" value="{{ now()->toDateString() }}" required>
                        <button type="submit">Registrar candidatura</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="cartao">
            <strong>Nenhuma vaga cadastrada.</strong>
            <p class="muted">Cadastre a primeira vaga que encontrou.</p>
        </div>
    @endforelse
@endsection
