<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('borrowings');
        Schema::dropIfExists('items');
        Schema::enableForeignKeyConstraints();

        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang')->unique();
            $table->string('nama_barang');
            $table->string('kategori'); // Buku, Alat Kantor, Fotografi
            $table->unsignedInteger('stok_total')->default(1);
            $table->unsignedInteger('stok_tersedia')->default(1);
            $table->string('kondisi')->default('Baik');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->string('kode_trx')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->unsignedInteger('jumlah')->default(1);
            $table->date('tanggal_pinjam');
            $table->date('tanggal_tenggat');
            $table->date('tanggal_kembali')->nullable();
            $table->string('status')->default('Pending'); // Pending, Approved, Borrowed, Returned, Rejected
            $table->string('keperluan')->nullable();
            $table->string('kondisi_kembali')->nullable();
            $table->string('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('borrowings');
        Schema::dropIfExists('items');
        Schema::enableForeignKeyConstraints();
    }
};