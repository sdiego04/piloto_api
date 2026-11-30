<?php

use App\Dominio\ObjetoDeValor\Uid;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['usuarios', 'alunos'] as $tabela) {
            if (!Schema::hasTable($tabela)) {
                continue;
            }

            foreach (DB::table($tabela)->select('id', 'uid')->get() as $linha) {
                if (Uid::valido((string) $linha->uid)) {
                    continue;
                }

                DB::table($tabela)->where('id', $linha->id)->update([
                    'uid' => (string) Uid::gerar(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Hash não é reversível para o identificador anterior.
    }
};
