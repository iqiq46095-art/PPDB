<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->string('nama_pengirim')->nullable();
            $table->integer('jumlah_transfer')->nullable();
            $table->date('tanggal_transfer')->nullable();
            $table->string('bank_pengirim')->nullable();
            $table->text('catatan_pembayaran')->nullable();
        });
    }

    public function down()
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropColumn(['nama_pengirim', 'jumlah_transfer', 'tanggal_transfer', 'bank_pengirim', 'catatan_pembayaran']);
        });
    }
};