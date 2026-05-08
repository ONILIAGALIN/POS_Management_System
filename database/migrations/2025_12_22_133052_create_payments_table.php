<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId("sale_id")->constrained();
            $table->enum("payment_method", ["Cash", "Gcash"]);
            $table->decimal("amount_paid", 10, 2);
            $table->string("transaction_reference")->nullable();
            $table->string("proof_image")->nullable();
            $table->dateTime("payment_date");
            $table->enum("status", ["Pending", "Completed", "Failed"])->default("Pending");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
