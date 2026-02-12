<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('playstations', function (Blueprint $table) {
            $table->id('id_ps');
            $table->string('tipe');
            $table->integer('hargaPerJam');
            $table->enum('status', ['tersedia','dipakai','pending'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('playstations');
    }
};

