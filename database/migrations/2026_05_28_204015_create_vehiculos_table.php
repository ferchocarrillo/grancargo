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
        Schema::create('vehiculos', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | INFORMACION VEHICULO
            |--------------------------------------------------------------------------
            */

            $table->string('placa')
                ->unique();

            $table->string('marca');

            $table->string('modelo');

            $table->string('tipo_vehiculo');

            /*
            |--------------------------------------------------------------------------
            | IMAGEN VEHICULO
            |--------------------------------------------------------------------------
            */

            $table->string('imagen');

            /*
            |--------------------------------------------------------------------------
            | CONTROL
            |--------------------------------------------------------------------------
            */

            $table->boolean('activo')
                ->default(true);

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
        Schema::dropIfExists('vehiculos');
    }
};
