<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('alat_id')
                ->constrained('alats')
                ->onDelete('cascade');

            $table->integer('jumlah');

            $table->text('alasan');

            $table->date('tanggal_kembali');

            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'returned'
            ])->default('pending');

            $table->unsignedBigInteger('approved_by')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};