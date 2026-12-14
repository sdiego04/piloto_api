<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mensalidades_financeiras', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uid')->unique();
            $table->foreignId('academia_id')->constrained('academias')->cascadeOnDelete();
            $table->uuid('aluno_uid');
            $table->foreign('aluno_uid')->references('uid')->on('alunos')->restrictOnDelete();
            $table->string('aluno_nome');
            $table->char('competencia', 7);
            $table->date('data_vencimento');
            $table->unsignedBigInteger('valor_centavos');
            $table->string('forma_pagamento', 16);
            $table->string('status', 16)->default('pending');
            $table->dateTime('paga_em')->nullable();
            $table->string('gateway_cobranca_id')->nullable();
            $table->timestamps();
            $table->unique(['academia_id', 'aluno_uid', 'competencia']);
            $table->index(['academia_id', 'competencia', 'status']);
            $table->index(['academia_id', 'data_vencimento', 'status']);
        });

        Schema::create('lancamentos_financeiros', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uid')->unique();
            $table->foreignId('academia_id')->constrained('academias')->cascadeOnDelete();
            $table->string('tipo', 16);
            $table->string('descricao');
            $table->unsignedBigInteger('valor_centavos');
            $table->date('data');
            $table->uuid('mensalidade_uid')->nullable()->unique();
            $table->foreign('mensalidade_uid')
                ->references('uid')
                ->on('mensalidades_financeiras')
                ->restrictOnDelete();
            $table->timestamps();
            $table->index(['academia_id', 'data', 'tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lancamentos_financeiros');
        Schema::dropIfExists('mensalidades_financeiras');
    }
};
