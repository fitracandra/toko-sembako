<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            if (! Schema::hasColumn('stock_movements', 'invoice_number')) {
                $table->string('invoice_number')->nullable()->after('source');
            }

            if (! Schema::hasColumn('stock_movements', 'source_name')) {
                $table->string('source_name')->nullable()->after('invoice_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            if (Schema::hasColumn('stock_movements', 'source_name')) {
                $table->dropColumn('source_name');
            }

            if (Schema::hasColumn('stock_movements', 'invoice_number')) {
                $table->dropColumn('invoice_number');
            }
        });
    }
};