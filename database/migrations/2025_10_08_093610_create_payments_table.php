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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->enum('status', ["paid","unpaid"]);
            $table->enum('type', ["cash","bank","cheque"]);
            $table->json('document')->nullable();
            $table->decimal('amount', 12, 2);
            $table->foreignId('block_id');
            $table->foreignId('user_id');
            $table->foreignId('customer_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
