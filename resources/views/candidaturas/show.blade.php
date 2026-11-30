@extends('layout')

@section('titulo', $candidatura->vaga->empresa . ' · BuscaVagas')

@section('conteudo')
    @php($vaga = $candidatura->vaga)
    <p><a href="{{ route('candidaturas.index') }}">&larr; Processos em aberto</a></p>

    <div class="linha" style="margin-bottom:16px">
        <div>
            <h1>{{ $vaga->empresa }}</h1>
            <p class="sub" style="margin:0">{{ $vaga->cargo }}</p>
        </div>
        <span class="etapa etapa-{{ $candidatura->etapa_atual->value }}">{{ $candidatura->etapa_atual->value }}</span>
    </div>

    <div class="cartao">
        <div class="grade">
            <div><span class="muted">Salário</span><br>{{ $vaga->salario ? 'R$ ' . number_format((float) $vaga->salario, 2, ',', '.') : '—' }}</div>
            <div><span class="muted">Horário</span><br>{{ $vaga->horario ?? '—' }}</div>
            <div><span class="muted">Localização</span><br>{{ $vaga->localizacao ?? '—' }}</div>
            <div><span class="muted">Origem</span><br>{{ $vaga->origem ?? '—' }}</div>
            <div><span class="muted">Inscrito em</span><br>{{ $candidatura->data_envio->format('d/m/Y') }}</div>
            <div><span class="muted">Link</span><br>@if ($vaga->link)<a href="{{ $vaga->link }}" target="_blank" rel="noopener">abrir vaga</a>@else — @endif</div>
        </div>
    </div>

    <div class="grade">
        {{-- Passos 5 e 6 --}}
        <form class="cartao" method="POST" action="{{ route('candidaturas.etapa', $candidatura) }}">
            @csrf
            <h2>Atualizar etapa</h2>
            <label for="etapa">Nova etapa</label>
            <select id="etapa" name="etapa">
                @foreach ($etapas as $etapa)
                    <option value="{{ $etapa->value }}" @selected($etapa === $candidatura->etapa_atual)>{{ $etapa->value }}</option>
                @endforeach
            </select>
            <button type="submit">Salvar etapa</button>
        </form>

        {{-- Passos 7 e 8 --}}
        <form class="cartao" method="POST" action="{{ route('candidaturas.agendar', $candidatura) }}">
            @csrf
            <h2>Agendar teste ou entrevista</h2>
            <label for="tipo">Tipo</label>
            <select id="tipo" name="tipo">
                @foreach ($tipos as $tipo)
                    <option value="{{ $tipo->value }}" @selected(old('tipo') === $tipo->value)>{{ $tipo->value }}</option>
                @endforeach
            </select>
            <label for="data_hora">Data e hora</label>
            <input id="data_hora" name="data_hora" type="datetime-local" value="{{ old('data_hora') }}" required>
            <label for="observacao">Observação</label>
            <input id="observacao" name="observacao" type="text" maxlength="255" value="{{ old('observacao') }}" placeholder="Ex.: link da chamada, o que estudar">
            <button type="submit">Agendar</button>
        </form>
    </div>

    <div class="grade">
        <div class="cartao">
            <h2>Compromissos</h2>
            <ul class="lista">
                @forelse ($candidatura->compromissos as $c)
                    <li>
                        <strong>{{ $c->tipo->value }}</strong> · {{ $c->data_hora->format('d/m/Y \à\s H:i') }}
                        @if ($c->data_hora->isPast())<span class="muted">(passado)</span>@endif
                        @if ($c->observacao)<div class="muted">{{ $c->observacao }}</div>@endif
                    </li>
                @empty
                    <li class="muted">Nenhum compromisso agendado.</li>
                @endforelse
            </ul>
        </div>

        <div class="cartao">
            <h2>Histórico de etapas</h2>
            <ul class="lista">
                @foreach ($candidatura->mudancas as $m)
                    <li><span class="etapa etapa-{{ $m->etapa->value }}">{{ $m->etapa->value }}</span> <span class="muted">{{ $m->data->format('d/m/Y H:i') }}</span></li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection
