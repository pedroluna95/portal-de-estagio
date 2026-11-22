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
        Schema::create('tutorial_progresso', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('usuario_id');
            $table->unsignedTinyInteger('etapa');
            $table->boolean('concluida')->default(true);
            $table->timestamps();

            $table->unique(['usuario_id', 'etapa']);
            $table->foreign('usuario_id')
                ->references('user_ID')
                ->on('usuarios')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutorial_progresso');
    }
};
