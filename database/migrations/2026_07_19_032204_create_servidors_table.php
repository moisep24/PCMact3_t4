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
    Schema::create('servidores', function (Blueprint $table) {
        $table->id();
        $table->foreignId('data_center_id')->constrained('data_centers')->onDelete('cascade');
        $table->string('nombre_host');
        $table->string('direccion_ip');
        $table->string('sistema_operativo');
        $table->string('estado');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servidors');
    }
};
