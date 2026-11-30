<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabelas do diagrama de classes (Etapa 3, seção 5).
 * Nenhuma tabela guarda CPF, senhas ou documentos pessoais (RNF07).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vagas', function (Blueprint $table) {
            $table->id();
            $table->string('empresa');
            $table->string('cargo');
            $table->decimal('salario', 10, 2)->nullable();
            $table->string('horario')->nullable();
            $table->string('localizacao')->nullable();
            $table->string('origem')->nullable();
            $table->string('link')->nullable();
            $table->date('prazo_inscricao')->nullable();
            $table->timestamps();
        });

        Schema::create('candidaturas', function (Blueprint $table) {
            $table->id();
            // Uma vaga tem no máximo uma candidatura (UC01, extensão 6a).
            $table->foreignId('vaga_id')->unique()->constrained('vagas')->cascadeOnDelete();
            $table->date('data_envio');
            $table->string('etapa_atual');
            $table->timestamps();
        });

        Schema::create('mudancas_de_etapa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidatura_id')->constrained('candidaturas')->cascadeOnDelete();
            $table->string('etapa');
            $table->dateTime('data');
        });

        Schema::create('compromissos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidatura_id')->constrained('candidaturas')->cascadeOnDelete();
            $table->string('tipo');
            $table->dateTime('data_hora');
            $table->string('observacao')->nullable();
            $table->timestamps();
        });

        Schema::create('lembretes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compromisso_id')->constrained('compromissos')->cascadeOnDelete();
            $table->dateTime('momento');
            $table->string('antecedencia'); // "24 h" ou "1 h" (RF06.1)
            $table->boolean('exibido')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lembretes');
        Schema::dropIfExists('compromissos');
        Schema::dropIfExists('mudancas_de_etapa');
        Schema::dropIfExists('candidaturas');
        Schema::dropIfExists('vagas');
    }
};
