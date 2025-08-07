<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Tambahkan kolom 'qr_code' ke tabel 'orders'.
            // Kolom ini akan menyimpan path ke file QR code.
            $table->string('qr_code')->nullable()->after('pembayaran');
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Hapus kolom 'qr_code' jika migrasi dibatalkan.
            $table->dropColumn('qr_code');
        });
    }
};
