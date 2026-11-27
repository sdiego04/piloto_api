<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('alunos', function (Blueprint $table) {
            $table->id();
            $table->string('uid')->unique();
            $table->string('nome_completo');
            $table->string('cpf')->unique();
            $table->date('data_nascimento');
            $table->string('email')->unique();
            $table->string('telefone');
            $table->string('cep');
            $table->string('rua');
            $table->string('numero');
            $table->string('cidade');
            $table->string('nome_emergencia');
            $table->string('telefone_emergencia');
            $table->enum('plano', ['mensal', 'trimestral', 'semestral']);
            $table->string('nome_turma');
            $table->enum('faixa', ['white', 'yellow', 'orange', 'green', 'blue', 'purple', 'brown', 'black']);
            $table->enum('nivel', ['beginner', 'intermediate', 'advanced']);
            $table->enum('status', ['active', 'overdue'])->default('active');
            $table->date('data_inicio');
            $table->integer('dia_vencimento');
            $table->text('notas_lesao')->nullable();
            $table->boolean('certificado_medico')->default(false);
            $table->date('data_ultimo_treinamento')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alunos');
    }
};
