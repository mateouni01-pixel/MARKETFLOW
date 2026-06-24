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
        Schema::table('categorias', function (Blueprint $table) {
            if (!Schema::hasColumn('categorias', 'empresa_id')) {
                $table->unsignedBigInteger('empresa_id')->nullable()->after('id');
            }
        });

        Schema::table('proveedors', function (Blueprint $table) {
            if (!Schema::hasColumn('proveedors', 'empresa_id')) {
                $table->unsignedBigInteger('empresa_id')->nullable()->after('id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categorias', function (Blueprint $table) {
            if (Schema::hasColumn('categorias', 'empresa_id')) {
                $table->dropColumn('empresa_id');
            }
        });

        Schema::table('proveedors', function (Blueprint $table) {
            if (Schema::hasColumn('proveedors', 'empresa_id')) {
                $table->dropColumn('empresa_id');
            }
        });
    }
};
