<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campamento_inscripciones', function (Blueprint $table) {
            $table->string('encargado_nombre')->nullable()->change();
            $table->string('encargado_telefono')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('campamento_inscripciones')
            ->whereNull('encargado_nombre')
            ->update(['encargado_nombre' => 'No aplica']);
        DB::table('campamento_inscripciones')
            ->whereNull('encargado_telefono')
            ->update(['encargado_telefono' => 'No aplica']);

        Schema::table('campamento_inscripciones', function (Blueprint $table) {
            $table->string('encargado_nombre')->nullable(false)->change();
            $table->string('encargado_telefono')->nullable(false)->change();
        });
    }
};
