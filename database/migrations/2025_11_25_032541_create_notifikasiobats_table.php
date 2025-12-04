<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('notifikasi_obats', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal_notif');
        $table->string('status');
        $table->string('pesan');
        $table->foreignId('obat_id')->constrained('obats')->cascadeonDelete();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifikasiobat');
    }
};
