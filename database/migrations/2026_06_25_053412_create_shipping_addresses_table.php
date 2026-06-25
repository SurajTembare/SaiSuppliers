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
        Schema::create('shipping_addresses', function (Blueprint $table) {
              $table->id();

        $table->unsignedBigInteger('user_id')->nullable();

        $table->string('name');

        $table->string('mobile');

        $table->string('pincode');

        $table->string('state');

        $table->string('district');

           $table->string('taluka')->nullable();

        $table->text('address');

        $table->string('address_type')->default('Home');

        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_addresses');
    }
};
