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
        Schema::create('auctions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                  ->constrained()
                  ->onDelete('cascade');
                   $table->decimal('min_increment',10,2)->default(100);

            $table->decimal('start_price', 10, 2);
            $table->decimal('current_price', 10, 2)->nullable();

            $table->dateTime('start_time');
            $table->dateTime('end_time');

            $table->enum('status', ['upcoming','active', 'completed'])
                  ->default('active');

           
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auctions');
    }
};
