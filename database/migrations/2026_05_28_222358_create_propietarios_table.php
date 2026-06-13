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
        Schema::create('propietarios', function (Blueprint $table) {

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

            $table->string('cedula');

            $table->string('lugar_expedicion');

            $table->string('email');

            $table->string('rh');

            $table->date('fecha_cumpleanos');

            /*
            |--------------------------------------------------------------------------
            | CONTACTO
            |--------------------------------------------------------------------------
            */

            $table->string('celular');

            $table->string('whatsapp');

            /*
            |--------------------------------------------------------------------------
            | FOTO PROPIETARIO
            |--------------------------------------------------------------------------
            */

            $table->string('foto_propietario');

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
        Schema::dropIfExists('propietarios');
    }
};
