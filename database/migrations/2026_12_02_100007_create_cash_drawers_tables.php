<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_drawers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->date('date')->unique();
            $table->unsignedBigInteger('opening_balance')->default(0);
            $table->unsignedBigInteger('closing_balance')->nullable();
            $table->string('status')->default('open'); // open | closed
            $table->text('notes')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('cash_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_drawer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type'); // income | expense
            $table->string('category');
            $table->string('payment_method')->default('cash'); // cash | transfer | qris
            $table->unsignedBigInteger('amount');
            $table->string('description')->nullable();
            $table->string('reference_code')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_transactions');
        Schema::dropIfExists('cash_drawers');
    }
};
