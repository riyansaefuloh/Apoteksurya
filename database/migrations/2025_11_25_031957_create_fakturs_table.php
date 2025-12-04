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
    Schema::create('fakturs', function (Blueprint $table) {
        $table->id();
        $table->string('no_faktur')->unique();
        $table->date('tanggal_faktur');
        $table->date('tanggal_jatuh_tempo');
        $table->decimal('total_tagihan', 12, 2);
        $table->string('status_pembayaran');
        $table->foreignId('distributor_id')->constrained('distributors')->cascadeonDelete();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faktur');
    }
};
