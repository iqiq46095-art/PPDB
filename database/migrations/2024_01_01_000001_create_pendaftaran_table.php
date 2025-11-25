<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('no_pendaftaran')->unique();
            $table->string('nisn');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('agama');
            $table->text('alamat');
            $table->string('asal_sekolah');
            $table->integer('tahun_lulus');
            $table->integer('jurusan_id');
            $table->integer('gelombang_id');
            $table->string('no_hp');
            $table->string('pas_foto')->nullable();
            $table->string('ijazah')->nullable();
            $table->string('kartu_keluarga')->nullable();
            $table->string('akte_kelahiran')->nullable();
            $table->string('bukti_transfer')->nullable();
            $table->string('payment_method')->nullable();
            $table->enum('status', ['MENUNGGU', 'DITERIMA', 'DITOLAK'])->default('MENUNGGU');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pendaftaran');
    }
};