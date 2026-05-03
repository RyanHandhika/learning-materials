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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('privilage', ['admin', 'petugas', 'peminjam'])->default('peminjam');
            $table->text('tentang')->nullable();
            $table->text('alamat')->nullable();
            $table->enum('jenisKelamin', ['-','Laki-laki','Perempuan'])->default('-');
            $table->enum('status', ['-','Lajang','Berpacaran','Sudah Menikah'])->default('-');
            $table->text('akunMedsos')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('privilage');
            $table->dropColumn('tentang');
            $table->dropColumn('alamat');
            $table->dropColumn('jenisKelamin');
            $table->dropColumn('status');
            $table->dropColumn('akunMedsos');
        });
    }
};
