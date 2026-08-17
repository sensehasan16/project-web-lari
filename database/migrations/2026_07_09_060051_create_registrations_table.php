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

            $table->foreignId('participant_id')->constrained('participants')->onDelete('cascade');
            $table->foreignId('event_id')->constrained('events')->onDelete('cascade');

            $table->dateTime('registered_at');

            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 20);
            $table->enum('gender', ['male', 'female']);
            $table->enum('jersey_size', ['S', 'M', 'L', 'XL', 'XXL']);

            $table->string('coupon_code', 50)->nullable();

            $table->decimal('final_price', 10, 2);

            $table->timestamps();

            $table->unique(['participant_id', 'event_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
