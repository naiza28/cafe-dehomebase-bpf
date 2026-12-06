<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('tipe_pesanan', ['dine-in', 'takeaway'])->default('dine-in')->after('nama_pemesan');
            $table->foreignId('meja_id')->nullable()->after('tipe_pesanan')->constrained('mejas')->onDelete('set null');
            $table->string('nomor_antrean', 20)->nullable()->after('meja_id');
            $table->text('catatan')->nullable()->after('total_harga');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['meja_id']);
            $table->dropColumn(['tipe_pesanan', 'meja_id', 'nomor_antrean', 'catatan']);
        });
    }
};
