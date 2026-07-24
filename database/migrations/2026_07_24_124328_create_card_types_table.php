<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('card_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('max_deposit', 12, 2);
            $table->decimal('min_deposit', 12, 2);
            $table->decimal('card_cost', 12, 2);
            $table->string('message');
            $table->string('icon')->nullable();
            $table->string('status')->default('active');
            $table->string('slug')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('card_types');
    }
};
