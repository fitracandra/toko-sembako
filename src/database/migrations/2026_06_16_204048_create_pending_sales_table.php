<?php

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pending_sales', function (Blueprint $table) {
            $table->id();

            $table->string('code')->unique();

            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Customer::class)->nullable()->constrained()->nullOnDelete();

            $table->string('new_customer_name')->nullable();
            $table->string('new_customer_phone')->nullable();
            $table->text('new_customer_address')->nullable();

            $table->json('items');
            $table->json('payment_data')->nullable();

            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('estimated_total', 15, 2)->default(0);

            $table->string('status')->default('pending');
            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pending_sales');
    }
};