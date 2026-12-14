<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('turma_alunos', function (Blueprint $table): void {
            $table->foreignId('turma_id')->constrained('turmas')->cascadeOnDelete();
            $table->uuid('aluno_uid');
            $table->foreign('aluno_uid')->references('uid')->on('alunos')->cascadeOnDelete();
            $table->timestamps();
            $table->primary(['turma_id', 'aluno_uid']);
        });

        DB::table('turmas')
            ->join('alunos', function (JoinClause $join): void {
                $join->on('alunos.academia_id', '=', 'turmas.academia_id')
                    ->on('alunos.nome_turma', '=', 'turmas.nome');
            })
            ->whereNotNull('alunos.nome_turma')
            ->select(['turmas.id as turma_id', 'alunos.uid as aluno_uid'])
            ->orderBy('turmas.id')
            ->orderBy('alunos.uid')
            ->chunk(500, static function ($alunos): void {
                $agora = now();
                DB::table('turma_alunos')->insertOrIgnore(
                    $alunos->map(static fn (object $aluno): array => [
                        'turma_id' => $aluno->turma_id,
                        'aluno_uid' => $aluno->aluno_uid,
                        'created_at' => $agora,
                        'updated_at' => $agora,
                    ])->all(),
                );
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('turma_alunos');
    }
};
