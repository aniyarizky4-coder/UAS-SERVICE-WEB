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
    Schema::create('activity_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('siswa_id')->constrained()->onDelete('cascade'); // Menyimpan ID user
        $table->string('activity');  // Deskripsi aktivitas
        $table->text('details')->nullable();  // Detail aktivitas
        $table->string('ip_address')->nullable();  // Alamat IP
        $table->string('user_agent')->nullable();  // User agent
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
