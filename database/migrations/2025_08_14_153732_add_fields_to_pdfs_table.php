<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pdfs', function (Blueprint $table) {
            $table->string('nomor_surat')->nullable()->after('id');
            $table->string('nama')->nullable()->after('nomor_surat');
            $table->string('nim')->nullable()->after('nama');
            $table->string('tanggal_sidang')->nullable()->after('pem2');
            $table->string('tgl_buat_surat')->nullable()->after('tanggal_sidang');
            $table->text('rejection_reason')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('pdfs', function (Blueprint $table) {
            $table->dropColumn(['nomor_surat', 'nama', 'nim', 'tanggal_sidang', 'tgl_buat_surat', 'rejection_reason']);
        });
    }
};
