<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'is_pre_order')) {
                $table->boolean('is_pre_order')->default(false)->after('is_ready_now');
            }
            if (!Schema::hasColumn('products', 'pre_order_days')) {
                $table->integer('pre_order_days')->default(2)->after('is_pre_order');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['is_pre_order', 'pre_order_days']);
        });
    }
};
