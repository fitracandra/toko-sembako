<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('purchases')) {
            Schema::table('purchases', function (Blueprint $table) {
                if (! Schema::hasColumn('purchases', 'supplier_name')) {
                    $table->string('supplier_name')->nullable()->after('supplier_id');
                }
            });

            if (Schema::hasColumn('purchases', 'supplier_id')) {
                DB::statement('ALTER TABLE purchases ALTER COLUMN supplier_id DROP NOT NULL');
            }
        }

        if (Schema::hasTable('purchase_items')) {
            Schema::table('purchase_items', function (Blueprint $table) {
                if (! Schema::hasColumn('purchase_items', 'profit_margin')) {
                    $table->decimal('profit_margin', 15, 2)->default(0)->after('purchase_price');
                }

                if (! Schema::hasColumn('purchase_items', 'selling_price')) {
                    $table->decimal('selling_price', 15, 2)->default(0)->after('profit_margin');
                }
            });
        }
    }

    public function down(): void
    {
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

        if (Schema::hasTable('purchases')) {
            Schema::table('purchases', function (Blueprint $table) {
                if (Schema::hasColumn('purchases', 'supplier_name')) {
                    $table->dropColumn('supplier_name');
                }
            });
        }
    }
};