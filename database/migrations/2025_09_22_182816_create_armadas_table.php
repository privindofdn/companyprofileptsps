<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('armadas', function (Blueprint $table) {
        $table->id();
        $table->string('nama'); // Nama Armada (misal Skylander R25)
        $table->text('deskripsi')->nullable(); // Deskripsi bus
        $table->string('kapasitas')->nullable();
        $table->string('fasilitas')->nullable();
        $table->string('trayek')->nullable();
        $table->string('foto_cover'); // Foto cover utama
        $table->json('foto_slider')->nullable(); // JSON array foto untuk carousel
        $table->timestamps();
    });
}
};
