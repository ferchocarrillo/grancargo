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
        Schema::create('auditorias', function (Blueprint $table) {

            $table->id();

            $table->foreignId('usuario_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('auditable_type');

            $table->unsignedBigInteger('auditable_id');
            
            $table->string('accion')->default('actualizacion');

            $table->json('datos_anteriores')->nullable();

            $table->json('datos_nuevos')->nullable();

            $table->text('motivo')->nullable();

            $table->timestamp('fecha_cambio')
                ->useCurrent();

            $table->timestamps();

            $table->index([
                'auditable_type',
                'auditable_id'
            ]);

            $table->index('usuario_id');
            $table->index('fecha_cambio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auditorias');
    }
};
