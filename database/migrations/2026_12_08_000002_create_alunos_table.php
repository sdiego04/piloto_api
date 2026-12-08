<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alunos', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uid')->unique();
            $table->foreignId('academia_id')->constrained('academias')->restrictOnDelete();
            $table->string('nome_completo');
            $table->string('cpf', 11);
            $table->date('data_nascimento');
            $table->string('email');
            $table->string('telefone', 11);
            $table->string('cep', 8)->default('');
            $table->string('rua')->default('');
            $table->string('numero')->default('');
            $table->string('cidade')->default('');
            $table->string('nome_emergencia');
            $table->string('telefone_emergencia', 11);
            $table->string('plano');
            $table->string('nome_turma');
            $table->string('faixa');
            $table->string('nivel');
            $table->string('status')->default('active');
            $table->date('data_inicio');
            $table->unsignedTinyInteger('dia_vencimento');
            $table->text('notas_lesao')->nullable();
            $table->boolean('certificado_medico')->default(false);
            $table->date('data_ultimo_treinamento')->nullable();
            $table->timestamps();
            $table->unique(['academia_id', 'cpf']);
            $table->unique(['academia_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alunos');
    }
};
