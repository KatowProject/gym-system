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
          Schema::create('members', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->string('no_member', 50)->unique();
            $table->string('nama', 100);
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();

            $table->foreignId('provinsi_id')
                ->nullable()
                ->constrained('provinsi')
                ->onUpdate('cascade')
                ->onDelete('set null');

            $table->foreignId('kabupaten_id')
                ->nullable()
                ->constrained('kabupaten')
                ->onUpdate('cascade')
                ->onDelete('set null');

            $table->foreignId('kecamatan_id')
                ->nullable()
                ->constrained('kecamatan')
                ->onUpdate('cascade')
                ->onDelete('set null');

            $table->string('foto', 255)->nullable();

            // timestamps with CURRENT_TIMESTAMP defaults
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate()->useCurrent();
          });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
