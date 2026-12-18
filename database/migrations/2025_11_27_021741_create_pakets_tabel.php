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
        Schema::create('pakets', function (Blueprint $table) {
            $table->id('paket_id');
            $table->string('kode_paket', 50);
            $table->enum('jenis_paket', ['masuk', 'keluar']);
            $table->dateTime('tanggal_input');
            $table->string('alamat_tujuan', 255);
            $table->enum('status', ['proses', 'selesai', 'dibatalkan'])->default('proses');

            $table->unsignedBigInteger('karyawan_id'); 
            $table->unsignedBigInteger('admin_id')->nullable();

            $table->foreign('karyawan_id')->references('user_id')->on('users');
            $table->foreign('admin_id')->references('user_id')->on('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pakets_tabel');
    }
};
