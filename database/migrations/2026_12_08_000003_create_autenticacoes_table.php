<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('autenticacoes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('usuario_id')->unique()->constrained('usuarios')->cascadeOnDelete();
            $table->string('senha_hash');
            $table->string('token', 64)->nullable()->unique();
            $table->dateTime('data_expiracao_token')->nullable();
            $table->string('refresh_token', 64)->nullable()->unique();
            $table->dateTime('data_expiracao_refresh_token')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('autenticacoes');
    }
};
