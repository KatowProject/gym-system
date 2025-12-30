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
        Schema::create('member_paket_gym', function (Blueprint $table) {
            $table->id();
            // member_id foreign key
            $table->foreignId('member_id')->constrained('users')->onDelete('cascade');
            // paket_gym_id foreign key
            $table->foreignId('paket_gym_id')->constrained('paket_gym')->onDelete('cascade');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->enum('status', ['active', 'expired', 'canceled'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member_paket_gym');
    }
};
