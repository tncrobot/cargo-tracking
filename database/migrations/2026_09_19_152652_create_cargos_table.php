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
        Schema::create('cargos', function (Blueprint $table) {
            $table->id();

      $table->string('tracking_number')->unique();

      $table->string('sender_name');
      $table->string('sender_contact')->nullable();

      $table->string('receiver_name');
      $table->string('receiver_contact')->nullable();

      $table->string('origin');
      $table->string('destination');

      $table->string('cargo_type')->nullable();
      $table->decimal('weight', 10, 2)->nullable();
      $table->decimal('shipping_fee', 10, 2)->nullable();

            $table->enum('status', [
              'Pending',
              'Picked Up',
              'In Transit',
              'Arrived at Hub',
              'Out for Delivery',
              'Delivered',
             'Cancelled'
        ])->default('Pending');

        $table->date('estimated_delivery')->nullable();

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cargos');
    }
};
