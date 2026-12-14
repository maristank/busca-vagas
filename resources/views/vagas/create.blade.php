@extends('layout')

@section('titulo', 'Nova vaga · BuscaVagas')

@section('conteudo')
    <p><a href="{{ route('vagas.index') }}">&larr; Vagas</a></p>
    <h1>Cadastrar vaga</h1>
    <p class="sub">Só empresa e cargo são obrigatórios. Se você já enviou a candidatura, marque a opção no fim do formulário.</p>

    {{-- UC01, passos 2 e 3 --}}
    <form class="cartao" method="POST" action="{{ route('vagas.store') }}" novalidate>
        @csrf
        <div class="grade">
            <div>
                <label for="empresa">Empresa *</label>
                <input id="empresa" name="empresa" type="text" maxlength="120" value="{{ old('empresa') }}" @error('empresa') class="invalido" aria-invalid="true" @enderror required>
                @error('empresa')<div class="msg-erro">{{ $message }}</div>@enderror
            </div>
            <div>
                <label for="cargo">Cargo *</label>
                <input id="cargo" name="cargo" type="text" maxlength="120" value="{{ old('cargo') }}" @error('cargo') class="invalido" aria-invalid="true" @enderror required>
                @error('cargo')<div class="msg-erro">{{ $message }}</div>@enderror
            </div>
            <div>
                <label for="salario">Salário ou bolsa (R$)</label>
                <input id="salario" name="salario" type="number" min="0" step="0.01" value="{{ old('salario') }}" placeholder="Ex.: 1500.00" @error('salario') class="invalido" aria-invalid="true" @enderror>
                @error('salario')<div class="msg-erro">{{ $message }}</div>@enderror
            </div>
            <div>
                <label for="horario">Horário</label>
                <input id="horario" name="horario" type="text" maxlength="120" value="{{ old('horario') }}" placeholder="Ex.: 30 h semanais">
            </div>
            <div>
                <label for="localizacao">Localização</label>
                <input id="localizacao" name="localizacao" type="text" maxlength="120" value="{{ old('localizacao') }}" placeholder="Ex.: Ouro Preto, MG ou Remoto">
            </div>
            <div>
                <label for="origem">Origem</label>
                <input id="origem" name="origem" type="text" maxlength="120" value="{{ old('origem') }}" list="origens" placeholder="Onde encontrou a vaga">
                <datalist id="origens">
                    <option value="LinkedIn"><option value="Gupy"><option value="Indeed"><option value="Site da empresa"><option value="Grupo de WhatsApp"><option value="Indicação">
                </datalist>
            </div>
            <div>
                <label for="link">Link da vaga</label>
                <input id="link" name="link" type="url" maxlength="255" value="{{ old('link') }}" placeholder="https://..." @error('link') class="invalido" aria-invalid="true" @enderror>
                @error('link')<div class="msg-erro">{{ $message }}</div>@enderror
            </div>
            <div>
                <label for="prazo_inscricao">Prazo de inscrição</label>
                <input id="prazo_inscricao" name="prazo_inscricao" type="date" min="{{ now()->toDateString() }}" value="{{ old('prazo_inscricao') }}" @error('prazo_inscricao') class="invalido" aria-invalid="true" @enderror>
                @error('prazo_inscricao')<div class="msg-erro">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- UC01, passo 5 e extensão 5a --}}
        <div class="cartao" style="margin:16px 0 0; background:var(--fundo)">
            <label class="check"><input type="checkbox" id="candidatou" name="candidatou" value="1" @checked(old('candidatou'))> Já enviei minha candidatura para esta vaga</label>
            <div id="campo-envio" @unless(old('candidatou')) hidden @endunless>
                <label for="data_envio">Data de envio</label>
                <input id="data_envio" name="data_envio" type="date" max="{{ now()->toDateString() }}" value="{{ old('data_envio', now()->toDateString()) }}" @error('data_envio') class="invalido" aria-invalid="true" @enderror>
                @error('data_envio')<div class="msg-erro">{{ $message }}</div>@enderror
            </div>
        </div>

        <button type="submit">Salvar</button>
    </form>

    <script>
        document.getElementById('candidatou').addEventListener('change', function () {
            document.getElementById('campo-envio').hidden = !this.checked;
        });
    </script>
@endsection
