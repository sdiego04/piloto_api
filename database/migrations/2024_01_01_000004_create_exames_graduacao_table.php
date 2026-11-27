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
        Schema::create('exames_graduacao', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('aluno_id');
            $table->unsignedBigInteger('prajied_atual_id');
            $table->unsignedBigInteger('prajied_proxima_id');
            $table->date('data_exame');
            $table->time('hora_exame');
            $table->string('status')->default('agendado');
            $table->timestamps();

            $table->foreign('aluno_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->foreign('prajied_atual_id')
                ->references('id')
                ->on('prajied')
                ->onDelete('restrict');

            $table->foreign('prajied_proxima_id')
                ->references('id')
                ->on('prajied')
                ->onDelete('restrict');

            $table->index('aluno_id');
            $table->index('status');
            $table->index('data_exame');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exames_graduacao');
    }
};
