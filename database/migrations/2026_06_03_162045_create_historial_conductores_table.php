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
        Schema::create('historial_conductores', function (Blueprint $table) {

            $table->id();

            $table->foreignId('vehiculo_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('conductor_anterior_id')
                ->nullable()
                ->constrained('conductores')
                ->nullOnDelete();

            $table->foreignId('conductor_nuevo_id')
                ->nullable()
                ->constrained('conductores')
                ->nullOnDelete();

            $table->text('motivo')
                ->nullable();

            $table->timestamp('fecha_cambio');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_conductores');
    }
};
