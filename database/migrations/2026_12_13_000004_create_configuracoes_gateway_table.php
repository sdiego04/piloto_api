<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuracoes_gateway', function (Blueprint $table): void {
            $table->foreignId('academia_id')->primary()->constrained('academias')->cascadeOnDelete();
            $table->string('provedor', 32)->nullable();
            $table->string('conta')->default('');
            $table->json('metodos');
            $table->boolean('cobranca_automatica')->default(true);
            $table->boolean('lembrete')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracoes_gateway');
    }
};
