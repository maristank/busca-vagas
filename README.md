# BuscaVagas

Organizador pessoal de candidaturas a vagas de estágio e emprego: registre vagas, acompanhe a etapa de cada processo seletivo e receba lembretes de testes e entrevistas.

Projeto da disciplina CSI485 — Engenharia de Software I (UFOP/ICEA, 2026/2).
Grupo: Bárbara Dayrell Haum, Maria Antônia Stankowich e Larissa Rodrigues de Souza.

## MVP (tag `mvp`, Etapa 4)

O MVP tem os dois casos de uso combinados com o cliente, com o fluxo normal e as extensões:

- **UC01 — Registrar candidatura**: cadastro de vaga (empresa e cargo obrigatórios, prazo de inscrição não pode estar no passado), com ou sem candidatura; candidatura registrada depois, pela tela Vagas; uma única candidatura por vaga.
- **UC02 — Acompanhar candidatura**: descrito abaixo, com as extensões 2a, 6a, 7a, 8a, 9a e 9b.

O roteiro para o avaliador está no [LEIAME.txt](LEIAME.txt).

## Incremento 1 (tag `incremento-1`)

Fluxo normal do caso de uso principal, **UC02 — Acompanhar candidatura**:

1. Lista dos processos em aberto, ordenada pelo compromisso mais próximo.
2. Detalhe da candidatura: dados da vaga, etapa atual, compromissos e histórico de etapas.
3. Atualização da etapa (Inscrito, Teste, Entrevista, Aprovado, Recusado, Desisti), com a data registrada.
4. Agendamento de teste ou entrevista, com lembretes 24 h e 1 h antes.
5. Lembretes mostrados como aviso dentro do sistema e como notificação do navegador.

Os dados são fictícios e vêm do seeder.

## Como executar

Requer PHP 8.2+ com a extensão `pdo_sqlite` e o Composer.

```bash
git clone https://github.com/maristank/busca-vagas.git
cd busca-vagas
composer install
cp .env.example .env
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate --seed
php artisan serve
```

Abra http://localhost:8000.

Para ver um lembrete: abra uma candidatura, agende uma entrevista para daqui a 61 minutos e aguarde cerca de 2 minutos com a página aberta. Clique em "Ativar notificações" para receber também a notificação do navegador.

Para voltar aos dados iniciais: `php artisan migrate:fresh --seed`.

## Testes

```bash
php artisan test
```

Os testes em `tests/Feature/RegistrarCandidaturaTest.php` (UC01) e `tests/Feature/AcompanharCandidaturaTest.php` (UC02) cobrem o fluxo normal e as extensões.

## Tecnologia

Laravel 12 (PHP), SQLite, Blade e a Notifications API do navegador. A justificativa e o registro de reuso estão no documento de modelagem da Etapa 3.
