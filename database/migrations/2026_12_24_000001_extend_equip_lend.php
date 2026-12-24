<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
        });
        Schema::table('items', function (Blueprint $t) {
            $t->foreignId('category_id')->nullable()->constrained()->restrictOnDelete();
            $t->string('photo')->nullable();
            $t->unsignedInteger('stok_rusak')->default(0);
            $t->unsignedInteger('stok_hilang')->default(0);
        });
        foreach (DB::table('items')->distinct()->pluck('kategori') as $name) {
            $id = DB::table('categories')->insertGetId(['name' => $name]);
            DB::table('items')->where('kategori', $name)->update(['category_id' => $id]);
        }
        Schema::table('users', fn (Blueprint $t) => $t->softDeletes());
        Schema::table('peminjaman', function (Blueprint $t) {
            $t->string('alasan')->nullable();
            $t->timestamp('read_at')->nullable();
            $t->softDeletes();
            $t->index(['item_id', 'status', 'borrow_date', 'due_date'], 'jadwal_barang');
        });
        Schema::create('pengembalian', function (Blueprint $t) {
            $t->id();
            $t->foreignId('peminjaman_id')->unique()->constrained('peminjaman');
            $t->unsignedInteger('baik');
            $t->unsignedInteger('rusak');
            $t->unsignedInteger('hilang');
        });
        foreach (DB::table('peminjaman')->where('status', 'returned')->get() as $row) {
            $counts = ['baik' => 0, 'rusak' => 0, 'hilang' => 0];
            $counts[$row->return_condition ?? 'baik'] = $row->quantity;
            DB::table('pengembalian')->insert(['peminjaman_id' => $row->id] + $counts);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
        Schema::table('peminjaman', function (Blueprint $t) {
            $t->dropIndex('jadwal_barang');
            $t->dropColumn(['alasan', 'read_at', 'deleted_at']);
        });
        Schema::table('users', fn (Blueprint $t) => $t->dropSoftDeletes());
        Schema::table('items', function (Blueprint $t) {
            $t->dropConstrainedForeignId('category_id');
            $t->dropColumn(['photo', 'stok_rusak', 'stok_hilang']);
        });
        Schema::dropIfExists('categories');
    }
};
