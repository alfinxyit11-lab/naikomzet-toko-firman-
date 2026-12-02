<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->after('order_code')->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->after('customer_id')->constrained()->nullOnDelete();
            $table->unsignedBigInteger('subtotal_amount')->default(0)->after('status');
            $table->unsignedBigInteger('discount_amount')->default(0)->after('subtotal_amount');
            $table->string('payment_method')->default('cash')->after('total_amount'); // cash | transfer | qris
            $table->unsignedBigInteger('payment_received')->default(0)->after('payment_method');
            $table->unsignedBigInteger('change_amount')->default(0)->after('payment_received');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->unsignedBigInteger('cost_price')->default(0)->after('unit_price');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('cost_price');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('customer_id');
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['subtotal_amount', 'discount_amount', 'payment_method', 'payment_received', 'change_amount']);
        });
    }
};
