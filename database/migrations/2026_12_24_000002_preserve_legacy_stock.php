<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', fn (Blueprint $table) => $table->unsignedInteger('stok_verifikasi')->default(0));
        // Selisih inventaris lama belum tentu rusak atau hilang.
        foreach (DB::table('items')->get() as $item) {
            $active = DB::table('peminjaman')->where('item_id', $item->id)->whereIn('status', ['approved', 'borrowed'])->sum('quantity');
            $gap = max(0, $item->stok_total - $item->stok_tersedia - $active - $item->stok_rusak - $item->stok_hilang);
            DB::table('items')->where('id', $item->id)->update(['stok_verifikasi' => $gap]);
        }
    }

    public function down(): void
    {
        Schema::table('items', fn (Blueprint $table) => $table->dropColumn('stok_verifikasi'));
    }
};
