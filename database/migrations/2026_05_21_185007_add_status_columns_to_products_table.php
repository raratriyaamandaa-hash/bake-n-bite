<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'is_ready_now')) {
                $table->boolean('is_ready_now')->default(false)->after('stock');
            }
            if (!Schema::hasColumn('products', 'is_pre_order')) {
                $table->boolean('is_pre_order')->default(false)->after('is_ready_now');
            }
            if (!Schema::hasColumn('products', 'pre_order_days')) {
                $table->integer('pre_order_days')->default(0)->after('is_pre_order');
            }
            if (!Schema::hasColumn('products', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('pre_order_days');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['is_ready_now', 'is_pre_order', 'pre_order_days', 'is_active']);
        });
    }
};
