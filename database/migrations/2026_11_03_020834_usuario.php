<?php

use App\Dominio\ObjetoDeValor\Uid;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('uid')->unique();
            $table->integer('tipo_pessoa')->default(0);
            $table->string('email')->unique();
            $table->string('senha')->nullable();
            $table->string('cpf', 11)->nullable();
            $table->string('nome')->nullable();
            $table->string('sobrenome')->nullable();
            $table->date('data_nascimento')->nullable();
            $table->string('cnpj', 14)->nullable();
            $table->string('razao_social')->nullable();
            $table->string('nome_fantasia')->nullable();
            $table->string('inscricao_estadual')->nullable();
            $table->timestamps();
        });

        DB::table('usuarios')->insert([
            [
                'uid' => (string) Uid::gerar(),
                'tipo_pessoa' => 0,
                'email' => 'ana.silva@example.com',
                'senha' => bcrypt('senha123'),
                'cpf' => '52998224725',
                'nome' => 'Ana Silva',
                'sobrenome' => 'Silva',
                'data_nascimento' => '1990-04-15',
                'cnpj' => null,
                'razao_social' => null,
                'nome_fantasia' => null,
                'inscricao_estadual' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'uid' => (string) Uid::gerar(),
                'tipo_pessoa' => 0,
                'email' => 'bruno.santos@example.com',
                'senha' => bcrypt('senha123'),
                'cpf' => '11144477735',
                'nome' => 'Bruno',
                'sobrenome' => 'Santos',
                'data_nascimento' => '1985-09-22',
                'cnpj' => null,
                'razao_social' => null,
                'nome_fantasia' => null,
                'inscricao_estadual' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'uid' => (string) Uid::gerar(),
                'tipo_pessoa' => 1,
                'email' => 'contato@acme.example',
                'senha' => bcrypt('senha123'),
                'cpf' => null,
                'nome' => null,
                'sobrenome' => null,
                'data_nascimento' => null,
                'cnpj' => '11222333000181',
                'razao_social' => 'Acme Tecnologia Ltda.',
                'nome_fantasia' => 'Acme Tecnologia',
                'inscricao_estadual' => '123456789',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'uid' => (string) Uid::gerar(),
                'tipo_pessoa' => 1,
                'email' => 'contato@horizonte.example',
                'senha' => bcrypt('senha123'),
                'cpf' => null,
                'nome' => null,
                'sobrenome' => null,
                'data_nascimento' => null,
                'cnpj' => '11444777000161',
                'razao_social' => 'Horizonte Comercio Ltda.',
                'nome_fantasia' => 'Horizonte Comercio',
                'inscricao_estadual' => '987654321',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
