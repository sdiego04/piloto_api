<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('responsaveis_alunos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('aluno_id')->unique()->constrained('alunos')->cascadeOnDelete();
            $table->string('nome');
            $table->string('cpf', 11);
            $table->string('telefone', 11);
            $table->string('email');
            $table->string('parentesco');
            $table->timestamps();
        });

        Schema::create('modelos_contrato', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uid')->unique();
            $table->foreignId('academia_id')->constrained('academias')->restrictOnDelete();
            $table->string('nome');
            $table->mediumText('conteudo');
            $table->timestamps();
        });

        Schema::create('contratos_alunos', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uid')->unique();
            $table->foreignId('academia_id')->constrained('academias')->restrictOnDelete();
            $table->uuid('aluno_uid')->unique();
            $table->foreign('aluno_uid')->references('uid')->on('alunos')->cascadeOnDelete();
            $table->string('modelo_nome');
            $table->mediumText('conteudo');
            $table->json('responsavel')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contratos_alunos');
        Schema::dropIfExists('modelos_contrato');
        Schema::dropIfExists('responsaveis_alunos');
    }
};
