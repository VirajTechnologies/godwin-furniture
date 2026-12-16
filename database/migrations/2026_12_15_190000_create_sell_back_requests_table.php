<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sell_back_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 32)->unique();
            $table->string('name', 150);
            $table->string('phone', 30);
            $table->text('address');
            $table->text('product_info');
            $table->string('bill_number', 100)->nullable();
            $table->string('bill_file_path', 500)->nullable();
            $table->string('branch', 150);
            $table->date('purchase_date');
            $table->string('new_product_choice', 255)->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 32)->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sell_back_requests');
    }
};
