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
        Schema::table('autenticacoes', function (Blueprint $table) {
            $table->string('refresh_token')->nullable()->after('data_expiracao_token');
            $table->dateTime('data_expiracao_refresh_token')->nullable()->after('refresh_token');
            $table->boolean('refresh_token_revogado')->default(false)->after('data_expiracao_refresh_token');
            
            $table->index('refresh_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('autenticacoes', function (Blueprint $table) {
            $table->dropIndex(['refresh_token']);
            $table->dropColumn(['refresh_token', 'data_expiracao_refresh_token', 'refresh_token_revogado']);
        });
    }
};
