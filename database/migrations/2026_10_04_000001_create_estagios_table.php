<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estagios', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('aluno_id');
            $table->unsignedInteger('orientador_id');
            $table->unsignedInteger('supervisor_id')->nullable();
            $table->string('local', 150);
            $table->date('data_inicio');
            $table->date('data_fim');
            $table->string('status', 20)->default('ativo');
            $table->string('ficha_assinada_path', 255)->nullable();
            $table->timestamp('ficha_assinada_em')->nullable();
            $table->string('relatorio_estagio_path', 255)->nullable();
            $table->timestamp('relatorio_estagio_em')->nullable();
            $table->json('avaliacao_supervisor')->nullable();
            $table->timestamp('avaliacao_supervisor_em')->nullable();
            $table->string('avaliacao_orientador_nota', 5)->nullable();
            $table->text('avaliacao_orientador_parecer')->nullable();
            $table->timestamp('avaliacao_orientador_em')->nullable();
            $table->timestamps();

            $table->foreign('aluno_id')
                ->references('user_id')
                ->on('alunos')
                ->restrictOnDelete();

            $table->foreign('orientador_id')
                ->references('orientador_ID')
                ->on('orientadores')
                ->restrictOnDelete();

            $table->foreign('supervisor_id')
                ->references('supervisor_ID')
                ->on('supervisores')
                ->nullOnDelete();

            $table->index(['aluno_id', 'status']);
            $table->index(['orientador_id', 'status']);
            $table->index(['supervisor_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estagios');
    }
};
