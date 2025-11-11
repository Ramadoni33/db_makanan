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
        Schema::table('detailpenjualans', function (Blueprint $table) {
            if (!Schema::hasColumn('detailpenjualans', 'id_makanan')) {
                $table->unsignedBigInteger('id_makanan');
            }
            if (!Schema::hasColumn('detailpenjualans', 'jumlah')) {
                $table->integer('jumlah');
            }
            if (!Schema::hasColumn('detailpenjualans', 'harga')) {
                $table->decimal('harga', 15, 2);
            }
            if (!Schema::hasColumn('detailpenjualans', 'id_makanan')) {
                $table->foreign('id_makanan')->references('id_makanan')->on('barangs')->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detailpenjualans', function (Blueprint $table) {
            $table->dropForeign(['id_makanan']);
            $table->dropColumn(['id_makanan', 'jumlah', 'harga']);
        });
    }
};
