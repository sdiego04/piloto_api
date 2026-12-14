<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('turmas', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uid')->unique();
            $table->foreignId('academia_id')->constrained('academias')->cascadeOnDelete();
            $table->string('nome');
            $table->string('nivel', 32);
            $table->string('professor');
            $table->timestamps();
            $table->unique(['academia_id', 'nome']);
        });

        Schema::create('turma_horarios', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('turma_id')->constrained('turmas')->cascadeOnDelete();
            $table->unsignedTinyInteger('dia_semana');
            $table->time('inicio');
            $table->time('fim');
            $table->timestamps();
            $table->unique(['turma_id', 'dia_semana']);
        });

        Schema::create('presencas_turmas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academia_id')->constrained('academias')->cascadeOnDelete();
            $table->uuid('turma_uid');
            $table->foreign('turma_uid')->references('uid')->on('turmas')->cascadeOnDelete();
            $table->uuid('aluno_uid');
            $table->foreign('aluno_uid')->references('uid')->on('alunos')->cascadeOnDelete();
            $table->date('data');
            $table->boolean('presente');
            $table->timestamps();
            $table->unique(['turma_uid', 'data', 'aluno_uid']);
            $table->index(['academia_id', 'data']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presencas_turmas');
        Schema::dropIfExists('turma_horarios');
        Schema::dropIfExists('turmas');
    }
};
