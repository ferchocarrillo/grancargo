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
        Schema::create('documentos', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | RELACION POLIMORFICA
            |--------------------------------------------------------------------------
            |
            | documentable_id
            | documentable_type
            |
            */

            $table->morphs('documentable');

            /*
            |--------------------------------------------------------------------------
            | DOCUMENTO
            |--------------------------------------------------------------------------
            */

            $table->string('tipo_documento');

            /*
            |--------------------------------------------------------------------------
            | INFORMACION DOCUMENTO
            |--------------------------------------------------------------------------
            */

            $table->string('numero_documento')
                ->nullable();

            $table->date('fecha_expedicion')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | ESTADOS
            |--------------------------------------------------------------------------
            |
            | OK = aprobado
            | 1 = revision
            | X = faltante
            |
            */

            $table->enum('estado', [
                'OK',
                'Actualizada',
                'Vencida',
                'En revision',
                'faltante'
            ])->default('faltante'); 

            /*
            |--------------------------------------------------------------------------
            | VENCIMIENTO
            |--------------------------------------------------------------------------
            */

            $table->date('fecha_vencimiento')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | ARCHIVO
            |--------------------------------------------------------------------------
            */

            $table->string('archivo')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | ALERTAS
            |--------------------------------------------------------------------------
            */

            $table->integer('dias_alerta')
                ->default(30);

            $table->boolean('alerta_activa')
                ->default(true);

            /*
            |--------------------------------------------------------------------------
            | OBSERVACIONES
            |--------------------------------------------------------------------------
            */

            $table->text('observaciones')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | CONTROL
            |--------------------------------------------------------------------------
            */

            $table->boolean('activo')
                ->default(true);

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
        Schema::dropIfExists('documentos');
    }
};
