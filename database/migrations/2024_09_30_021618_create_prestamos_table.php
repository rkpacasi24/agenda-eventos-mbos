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
        Schema::create('prestamos_2024', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('evento_id')->nullable();
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('inventario_id');
            $table->unsignedBigInteger('requerimiento_id')->nullable();
            $table->integer('cantidad');
            $table->datetime('fechahora_ini');
            $table->datetime('fechahora_fin');
            $table->datetime('fechahora_devolucion')->nullable();
            $table->string('descripcion_devolucion')->nullable()->default('');
            $table->string('estado', 17); //POR CONFIRMAR, CONFIRMADO, ANULADO, REALIZADO, REALIZADO CON OBS

            $table->foreign('item_id')->references('id')->on('items');
            $table->foreign('inventario_id')->references('id')->on('inventarios');
            $table->foreign('evento_id')->references('id')->on('eventos')->onDelete('set null');
            $table->foreign('requerimiento_id')->references('id')->on('requerimientos')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestamos_2024');
    }
};
