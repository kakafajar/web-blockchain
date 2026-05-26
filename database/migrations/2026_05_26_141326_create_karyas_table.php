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
        Schema::create('karyas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Hubungan ke tabel User
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('file_hash')->unique();
            $table->string('ipfs_hash')->nullable();
        $table->string('wallet_address')->nullable(); // Alamat wallet crypto user
        $table->string('tx_hash')->nullable();
        $table->enum('status', ['Pending', 'Verified', 'Rejected', 'Minted'])->default('Pending');
        $table->text('klausul_lisensi')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('karyas');
    }
};
