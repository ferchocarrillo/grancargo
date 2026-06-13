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
        Schema::create('conductores', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | RELACION VEHICULO
            |--------------------------------------------------------------------------
            */

            $table->foreignId('vehiculo_id')
                ->constrained('vehiculos')
                ->onDelete('cascade');

            /*
            |--------------------------------------------------------------------------
            | DATOS PERSONALES
            |--------------------------------------------------------------------------
            */
            $table->string('nombres');
            $table->string('apellidos');
            $table->string('cedula')->nullable();

            /*
            |--------------------------------------------------------------------------
            | CONTACTO
            |--------------------------------------------------------------------------
            */
            $table->string('celular');
            $table->string('whatsapp');
            /*
            |--------------------------------------------------------------------------
            | INFORMACION PERSONAL
            |--------------------------------------------------------------------------
            */

            $table->string('rh');
            $table->date('fecha_cumpleanos');
            /*
            |--------------------------------------------------------------------------
            | FOTO CONDUCTOR
            |--------------------------------------------------------------------------
            */

            $table->string('foto_conductor');
            /*
            |--------------------------------------------------------------------------
            | DOTACION
            |--------------------------------------------------------------------------
            */
            $table->string('camisa');
            $table->string('pantalon');
            $table->string('botas');
            /*
            |--------------------------------------------------------------------------
            | HISTORIAL
            |--------------------------------------------------------------------------
            */

            $table->boolean('activo')
                ->default(true);
            $table->date('fecha_inicio')
                ->nullable();
            $table->date('fecha_fin')
                ->nullable();
            /*
            |--------------------------------------------------------------------------
            | OBSERVACIONES
            |--------------------------------------------------------------------------
            */
            $table->text('observaciones')
                ->nullable();
            /*
            |--------------------------------------------------------------------------
            | SISTEMA
            |--------------------------------------------------------------------------
            */

            $table->softDeletes();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conductores');
    }
};
