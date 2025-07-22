<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('palace_id')->constrained('palaces')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('status')->default('confirmed');
            $table->timestamps();
            $table->unique(['palace_id', 'date', 'start_time', 'end_time'], 'unique_booking');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
}; 