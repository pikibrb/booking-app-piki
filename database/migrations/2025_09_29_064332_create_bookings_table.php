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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sub_field_id')->constrained('sub_fields')->onDelete('cascade');

            $table->string('customer_name');
            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');

            // status booking
            $table->enum('status', ['pending', 'confirmed', 'canceled'])->default('pending');

            // pembayaran
            $table->enum('payment_status', ['unpaid', 'paid', 'partial'])->default('unpaid');
            $table->decimal('payment_amount', 10, 2)->nullable();
            $table->string('payment_method')->nullable(); // misal: transfer, cash
            $table->string('payment_reference')->nullable(); // no invoice / bukti

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
