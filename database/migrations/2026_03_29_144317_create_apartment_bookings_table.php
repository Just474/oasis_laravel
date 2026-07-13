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
        Schema::create('apartment_bookings', function (Blueprint $table) {
            $table->id();
            $table->date('rent_from');
            $table->date('rent_to');
            $table->decimal('amount',10,2)  ;
            $table->string('status')->default('Ожидание оплаты');
            $table->string('payment_id')->nullable();
            $table->foreignId('apartment_id')->constrained('apartments');
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {


        Schema::dropIfExists('apartment_bookings');
    }
};
