<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('ticket_nonce')->unique();
            $table->boolean('is_inside')->default(false);
            $table->timestamp('last_checkin')->nullable();
            $table->timestamp('last_checkout')->nullable();
            $table->timestamps();
            
            $table->unique(['event_id', 'user_id']);
            $table->index('ticket_nonce');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
