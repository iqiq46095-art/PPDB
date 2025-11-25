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
        Schema::table('pendaftaran', function (Blueprint $table) {
            // Ubah tipe kolom jurusan_id dari integer ke unsignedBigInteger
            $table->unsignedBigInteger('jurusan_id')->change();
            
            // Tambahkan foreign key constraint dengan cascade
            $table->foreign('jurusan_id')
                  ->references('id')
                  ->on('jurusans')
                  ->onUpdate('cascade')
                  ->onDelete('restrict'); // Prevent deletion if there are related records
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropForeign(['jurusan_id']);
        });
    }
};