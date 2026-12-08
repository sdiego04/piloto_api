<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('graduacoes', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uid')->unique();
            $table->foreignId('aluno_id')->constrained('alunos')->cascadeOnDelete();
            $table->string('faixa');
            $table->unsignedInteger('grau')->nullable();
            $table->date('data_graduacao')->nullable();
            $table->text('observacoes')->nullable();
            $table->string('origem');
            $table->timestamps();
            $table->index(['aluno_id', 'data_graduacao', 'id']);
        });

        DB::table('alunos')->orderBy('id')->chunkById(500, function ($alunos): void {
            $registros = [];
            foreach ($alunos as $aluno) {
                $registros[] = [
                    'uid' => (string) Str::uuid(),
                    'aluno_id' => $aluno->id,
                    'faixa' => $aluno->faixa,
                    'grau' => null,
                    'data_graduacao' => null,
                    'origem' => 'migracao',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            DB::table('graduacoes')->insert($registros);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('graduacoes');
    }
};
