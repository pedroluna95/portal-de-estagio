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
        if (! Schema::hasColumn('presencas', 'tipo')) {
            Schema::table('presencas', function (Blueprint $table) {
                $table->string('tipo', 20)->default('comparecimento')->after('modo');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('presencas', 'tipo')) {
            Schema::table('presencas', function (Blueprint $table) {
                $table->dropColumn('tipo');
            });
        }
    }
};
