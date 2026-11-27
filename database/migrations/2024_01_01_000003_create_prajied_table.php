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
        Schema::create('prajied', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100)->unique();
            $table->string('cor', 7);
            $table->string('cor_secundaria', 7)->nullable();
            $table->integer('posicao')->unique();
            $table->integer('total_alunos')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index('posicao');
            $table->index('ativo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prajied');
    }
};
