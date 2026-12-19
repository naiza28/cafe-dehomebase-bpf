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
    Schema::table('orders', function (Blueprint $table) {
        $table->enum('metode_pembayaran', ['tunai', 'qris'])->default('tunai')->after('total_harga');
        $table->integer('uang_dibayar')->default(0)->after('metode_pembayaran');
        $table->integer('kembalian')->default(0)->after('uang_dibayar');
    });
}

public function down(): void
{
    Schema::table('orders', function (Blueprint $table) {
        $table->dropColumn(['metode_pembayaran', 'uang_dibayar', 'kembalian']);
    });
}
    
};
