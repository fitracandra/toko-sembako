<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('product_units')) {
            Schema::table('product_units', function (Blueprint $table) {
                if (! Schema::hasColumn('product_units', 'profit_margin')) {
                    $table->decimal('profit_margin', 15, 2)->default(0);
                }

                if (! Schema::hasColumn('product_units', 'discount_amount')) {
                    $table->decimal('discount_amount', 15, 2)->default(0);
                }

                if (! Schema::hasColumn('product_units', 'profit_after_discount')) {
                    $table->decimal('profit_after_discount', 15, 2)->default(0);
                }
            });
        }

        if (Schema::hasTable('purchase_items')) {
            Schema::table('purchase_items', function (Blueprint $table) {
                if (! Schema::hasColumn('purchase_items', 'profit_margin')) {
                    $table->decimal('profit_margin', 15, 2)->default(0);
                }

                if (! Schema::hasColumn('purchase_items', 'selling_price')) {
                    $table->decimal('selling_price', 15, 2)->default(0);
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('product_units')) {
            Schema::table('product_units', function (Blueprint $table) {
                if (Schema::hasColumn('product_units', 'profit_after_discount')) {
                    $table->dropColumn('profit_after_discount');
                }

                if (Schema::hasColumn('product_units', 'discount_amount')) {
                    $table->dropColumn('discount_amount');
                }

                if (Schema::hasColumn('product_units', 'profit_margin')) {
                    $table->dropColumn('profit_margin');
                }
            });
        }

        if (Schema::hasTable('purchase_items')) {
            Schema::table('purchase_items', function (Blueprint $table) {
                if (Schema::hasColumn('purchase_items', 'selling_price')) {
                    $table->dropColumn('selling_price');
                }

                if (Schema::hasColumn('purchase_items', 'profit_margin')) {
                    $table->dropColumn('profit_margin');
                }
            });
        }
    }
};