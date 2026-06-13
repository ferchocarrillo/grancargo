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
        Schema::create('documento_historiales', function (Blueprint $table) {

            $table->id();

            // Usuario que realizó el cambio
            $table->foreignId('usuario_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Relación polimórfica
            $table->morphs('documentable');

            // Tipo de documento
            $table->string('tipo', 100);

            // Motivo del cambio o renovación
            $table->text('motivo')
                ->nullable();

            // Archivo anterior y nuevo
            $table->string('archivo_anterior')
                ->nullable();

            $table->string('archivo_nuevo')
                ->nullable();

            // Fechas de expedición
            $table->date('fecha_expedicion_anterior')
                ->nullable();

            $table->date('fecha_expedicion_nueva')
                ->nullable();

            // Fechas de vencimiento
            $table->date('vencimiento_anterior')
                ->nullable();

            $table->date('vencimiento_nuevo')
                ->nullable();

            // Momento exacto del cambio
            $table->timestamp('fecha_cambio');

            $table->timestamps();

            // Índices para consultas frecuentes
            $table->index('tipo');
            $table->index('fecha_cambio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documento_historiales');
    }
};
