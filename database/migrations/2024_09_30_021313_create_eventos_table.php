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
        Schema::create('eventos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion');
            $table->datetime('fechahora_ini');
            $table->datetime('fechahora_fin');
            $table->datetime('fechahora_devolucion')->nullable();
            $table->text('descripcion_devolucion')->nullable();
            $table->double('precio');
            $table->boolean('limpieza')->default(0); //  (0: No, 1: Si)
            $table->boolean('parqueo')->default(0);
            $table->boolean('banios')->default(0);
            $table->string('encargado')->nullable();
            $table->unsignedBigInteger('ubicacion_id');
            $table->unsignedBigInteger('tipo_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('ministerio_id');
            $table->unsignedBigInteger('cliente_id');
            $table->unsignedBigInteger('cuenta_id');
            $table->string('estado', 17); //POR CONFIRMAR, CONFIRMADO, ANULADO, REALIZADO, REALIZADO CON OBS

            $table->foreign('ubicacion_id')->references('id')->on('ubicacions');
            $table->foreign('tipo_id')->references('id')->on('tipos');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('ministerio_id')->references('id')->on('ministerios');
            $table->foreign('cliente_id')->references('id')->on('clientes');
            $table->foreign('cuenta_id')->references('id')->on('cuentas');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eventos');
    }
};
