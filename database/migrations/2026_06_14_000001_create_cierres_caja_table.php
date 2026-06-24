<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cierres_caja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('total_efectivo', 12, 2)->default(0);
            $table->decimal('total_qr', 12, 2)->default(0);
            $table->decimal('total_tarjeta', 12, 2)->default(0);
            $table->decimal('total_general', 12, 2)->default(0);
            $table->unsignedInteger('cantidad_ventas')->default(0);
            $table->text('notas')->nullable();
            $table->timestamp('fecha_cierre');
            $table->timestamps();
        });

        Schema::table('ventas', function (Blueprint $table) {
            $table->foreignId('cierre_caja_id')->nullable()->after('metodo_pago_id')->constrained('cierres_caja')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cierre_caja_id');
        });

        Schema::dropIfExists('cierres_caja');
    }
};
