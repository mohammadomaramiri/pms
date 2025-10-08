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
        Schema::create('blocks', function (Blueprint $table) {
            $table->id();
            $table->boolean('status')->default(true);
            $table->enum('property_type', ["apartment","shop","basement","rooftop"]);
            $table->enum('deal_type', ["rental","sale","mortgage"]);
            $table->string('unique_id')->unique();
            $table->string('floor')->nullable();
            $table->string('owner_name')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->decimal('rent', 12, 2)->nullable();
            $table->integer('rooms')->nullable();
            $table->decimal('area', 10, 2)->nullable();
            $table->text('description')->nullable();
            $table->foreignId('building_id');
            $table->foreignId('customer_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blocks');
    }
};
