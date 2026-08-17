<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->enum('payment_status', ['pending', 'paid', 'failed'])
                ->default('pending')
                ->after('final_price');

            $table->string('midtrans_order_id')->nullable()->unique()->after('payment_status');

            $table->string('snap_token')->nullable()->after('midtrans_order_id');

            $table->dateTime('paid_at')->nullable()->after('snap_token');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn(['payment_status', 'midtrans_order_id', 'snap_token', 'paid_at']);
        });
    }
};
