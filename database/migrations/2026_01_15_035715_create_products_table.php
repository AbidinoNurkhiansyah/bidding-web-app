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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name', 150);
            $table->integer('qty')->default(1);
            $table->string('oem', 10)->default('Pcs');
            $table->text('description')->nullable();
            $table->float('start_bid')->default(0);
            $table->float('regular_price')->default(0);
            $table->dateTime('bid_end_datetime')->nullable();
            $table->string('img_fname', 60)->nullable();
            $table->unsignedBigInteger('id_winner')->default(0);
            $table->integer('email')->default(0);
            $table->integer('email_winner')->default(0);
            $table->string('NoIDPartNo', 15)->nullable();
            $table->string('editor')->nullable();
            $table->string('quotation_no')->nullable();
            $table->string('quo_temp', 100)->nullable();
            $table->dateTime('delivery_date')->nullable();
            $table->string('status', 3)->default('NEW');
            $table->tinyInteger('otb_stat')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
