<?php

use App\Models\ProductUnit;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->foreignIdFor(ProductUnit::class)->nullable()->after('product_id')->nullOnDelete();

            $table->string('unit_name')->nullable()->after('quantity');
            $table->unsignedInteger('conversion_qty')->default(1)->after('unit_name');
            $table->unsignedInteger('base_quantity')->default(0)->after('conversion_qty');
        });
    }

    public function down(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropConstrainedForeignIdFor(ProductUnit::class);
            $table->dropColumn([
                'unit_name',
                'conversion_qty',
                'base_quantity',
            ]);
        });
    }
};