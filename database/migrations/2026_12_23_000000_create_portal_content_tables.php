<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beritas', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('kategori');
            $table->text('ringkasan');
            $table->longText('isi');
            $table->string('sumber_url')->nullable();
            $table->string('gambar')->nullable();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('pengumumans', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->longText('isi');
            $table->date('tanggal_berlaku')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('prodis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jenjang');
            $table->string('akreditasi');
            $table->text('deskripsi');
            $table->text('visi');
            $table->longText('misi');
            $table->timestamps();
        });

        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kategori');
            $table->text('deskripsi');
            $table->unsignedInteger('kapasitas')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
        });

        Schema::create('legal_services', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->enum('tipe', ['bantuan_hukum', 'artikel_hukum']);
            $table->text('ringkasan');
            $table->longText('isi');
            $table->text('sumber_referensi')->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_services');
        Schema::dropIfExists('fasilitas');
        Schema::dropIfExists('prodis');
        Schema::dropIfExists('pengumumans');
        Schema::dropIfExists('beritas');
    }
};