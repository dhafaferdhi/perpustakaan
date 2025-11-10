<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pdfs', function (Blueprint $table) {
            // Drop old columns
            $table->dropColumn(['nama', 'nim', 'judul_ta', 'tanggal_sidang', 'tgl_buat_surat']);
            
            // Add new columns
            $table->string('title')->after('id');
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->after('title');
            $table->text('description')->nullable()->after('pem2');
        });
    }

    public function down(): void
    {
        Schema::table('pdfs', function (Blueprint $table) {
            // Drop new columns
            $table->dropForeign(['user_id']);
            $table->dropColumn(['title', 'user_id', 'description']);
            
            // Add back old columns
            $table->string('nama')->after('id');
            $table->string('nim')->after('nama');
            $table->string('judul_ta')->after('nim');
            $table->string('tanggal_sidang')->after('pem2');
            $table->string('tgl_buat_surat')->nullable()->after('tanggal_sidang');
        });
    }
};
