<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academias', function (Blueprint $table): void {
            $table->id();
            $table->string('nome');
            $table->timestamps();
        });

        Schema::table('usuarios', function (Blueprint $table): void {
            $table->foreignId('academia_id')->nullable()->constrained('academias')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('academia_id');
        });
        Schema::dropIfExists('academias');
    }
};
