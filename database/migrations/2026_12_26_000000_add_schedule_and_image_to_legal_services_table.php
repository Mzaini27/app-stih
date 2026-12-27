<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('legal_services', function (Blueprint $table) {
            $table->string('jadwal_kontak', 255)->nullable()->after('isi');
            $table->string('gambar')->nullable()->after('jadwal_kontak');
        });
    }

    public function down(): void
    {
        Schema::table('legal_services', function (Blueprint $table) {
            $table->dropColumn(['jadwal_kontak', 'gambar']);
        });
    }
};
