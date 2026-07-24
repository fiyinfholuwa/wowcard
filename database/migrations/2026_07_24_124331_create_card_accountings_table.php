<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('card_accountings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fu_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('rc_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('gifting_type');
            $table->boolean('paid')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('card_accountings');
    }
};
