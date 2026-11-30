<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::create('autenticacoes_tmp', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_id')->unique();
            $table->string('senha_hash');
            $table->string('token')->nullable();
            $table->dateTime('data_expiracao_token')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();
            $table->string('refresh_token')->nullable();
            $table->dateTime('data_expiracao_refresh_token')->nullable();
            $table->boolean('refresh_token_revogado')->default(false);

            $table->foreign('usuario_id')
                ->references('id')
                ->on('usuarios')
                ->onDelete('cascade');
            $table->index('token');
            $table->index('refresh_token');
        });

        DB::statement('INSERT INTO autenticacoes_tmp (
            id, usuario_id, senha_hash, token, data_expiracao_token, ativo, created_at, updated_at,
            refresh_token, data_expiracao_refresh_token, refresh_token_revogado
        ) SELECT
            id, usuario_id, senha_hash, token, data_expiracao_token, ativo, created_at, updated_at,
            refresh_token, data_expiracao_refresh_token, refresh_token_revogado
        FROM autenticacoes');

        Schema::drop('autenticacoes');
        Schema::rename('autenticacoes_tmp', 'autenticacoes');
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::table('autenticacoes', function (Blueprint $table) {
            $table->dropForeign(['usuario_id']);
            $table->foreign('usuario_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }
};
