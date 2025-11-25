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
            // Cek dan tambahkan field jika belum ada
            if (!Schema::hasColumn('pendaftaran', 'no_hp')) {
                $table->string('no_hp')->nullable()->after('gelombang_id');
            }
            if (!Schema::hasColumn('pendaftaran', 'pas_foto')) {
                $table->string('pas_foto')->nullable()->after('no_hp');
            }
            if (!Schema::hasColumn('pendaftaran', 'ijazah')) {
                $table->string('ijazah')->nullable()->after('pas_foto');
            }
            if (!Schema::hasColumn('pendaftaran', 'kartu_keluarga')) {
                $table->string('kartu_keluarga')->nullable()->after('ijazah');
            }
            if (!Schema::hasColumn('pendaftaran', 'akte_kelahiran')) {
                $table->string('akte_kelahiran')->nullable()->after('kartu_keluarga');
            }
            if (!Schema::hasColumn('pendaftaran', 'bukti_transfer')) {
                $table->string('bukti_transfer')->nullable()->after('akte_kelahiran');
            }
            if (!Schema::hasColumn('pendaftaran', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('bukti_transfer');
            }
            // Update status enum jika perlu
            $table->enum('status', ['MENUNGGU', 'TERVERIFIKASI', 'DITERIMA', 'DITOLAK'])->default('MENUNGGU')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropColumn([
                'no_hp', 'pas_foto', 'ijazah', 'kartu_keluarga', 
                'akte_kelahiran', 'bukti_transfer', 'payment_method'
            ]);
        });
    }
};
