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
        Schema::create('requerimientos', function (Blueprint $table) {
            $table->id();
            $table->text('descripcion');
            $table->datetime('fechahora_ini');
            $table->datetime('fechahora_fin');
            $table->datetime('fechahora_devolucion')->nullable();
            $table->text('descripcion_devolucion')->nullable();
            $table->double('precio');

            $table->unsignedBigInteger('cliente_id');
            $table->unsignedBigInteger('cuenta_id');
            $table->unsignedBigInteger('user_id');
            $table->string('estado', 17); //POR CONFIRMAR, CONFIRMADO, ANULADO, REALIZADO, REALIZADO CON OBS

            $table->foreign('cliente_id')->references('id')->on('clientes');
            $table->foreign('cuenta_id')->references('id')->on('cuentas');
            $table->foreign('user_id')->references('id')->on('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requerimientos');
    }
};
