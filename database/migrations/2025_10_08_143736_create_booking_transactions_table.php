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
        Schema::create('booking_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->string('status');
            $table->date('started_at')->index(); // index untuk mempercepat pencarian data berdasarkan kolom started_at. biasa disebut table indexing
            $table->time('time_at');
            $table->integer('sub_total');
            $table->integer('tax')->default(0);
            $table->integer('grand_total');
            $table->string('proof');
            $table->timestamps();
            $table->softDeletes(); // berguna untuk menghapus data sementara
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_transactions');
    }
};
