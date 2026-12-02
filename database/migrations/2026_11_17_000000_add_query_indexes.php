<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('repair_requests', function (Blueprint $table) {
            $table->index('created_at', 'repair_requests_created_at_index');
            $table->index(['user_id', 'created_at'], 'repair_requests_user_created_index');
            $table->index(['email', 'created_at'], 'repair_requests_email_created_index');
            $table->index(['assigned_to', 'created_at'], 'repair_requests_assigned_created_index');
            $table->index(['status', 'created_at'], 'repair_requests_status_created_index');
            $table->index(['priority', 'created_at'], 'repair_requests_priority_created_index');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index('created_at', 'orders_created_at_index');
            $table->index(['user_id', 'created_at'], 'orders_user_created_index');
            $table->index(['email', 'created_at'], 'orders_email_created_index');
            $table->index(['assigned_to', 'status', 'created_at'], 'orders_assigned_status_created_index');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index(['category', 'name'], 'products_category_name_index');
        });
    }

    public function down(): void
    {
        Schema::table('repair_requests', function (Blueprint $table) {
            $table->dropIndex('repair_requests_created_at_index');
            $table->dropIndex('repair_requests_user_created_index');
            $table->dropIndex('repair_requests_email_created_index');
            $table->dropIndex('repair_requests_assigned_created_index');
            $table->dropIndex('repair_requests_status_created_index');
            $table->dropIndex('repair_requests_priority_created_index');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_created_at_index');
            $table->dropIndex('orders_user_created_index');
            $table->dropIndex('orders_email_created_index');
            $table->dropIndex('orders_assigned_status_created_index');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_category_name_index');
        });
    }
};
