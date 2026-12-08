<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table): void {
            $table->boolean('administrador')->default(false);
        });

        $primeiros = DB::table('usuarios')->whereNotNull('academia_id')
            ->selectRaw('MIN(id) as id')->groupBy('academia_id')->pluck('id');
        foreach ($primeiros->chunk(500) as $ids) {
            DB::table('usuarios')->whereIn('id', $ids->all())->update(['administrador' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table): void {
            $table->dropColumn('administrador');
        });
    }
};
