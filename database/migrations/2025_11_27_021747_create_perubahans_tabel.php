<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('perubahans', function (Blueprint $table) {
            $table->id('log_id');
            $table->unsignedBigInteger('paket_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('aksi', ['tambah', 'ubah', 'hapus']);
            $table->dateTime('waktu');
            $table->string('keterangan', 255)->nullable();

            $table->foreign('paket_id')->references('paket_id')->on('pakets');
            $table->foreign('user_id')->references('user_id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perubahans_tabel');
    }
};
