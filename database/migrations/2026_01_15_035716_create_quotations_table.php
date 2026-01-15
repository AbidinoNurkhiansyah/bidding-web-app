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
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->tinyInteger('rev')->default(0);
            $table->string('quotation_no', 50)->nullable();
            $table->string('status', 20)->default('New');
            $table->string('u_files')->nullable();
            $table->string('po_no', 15)->nullable();
            $table->string('delivery', 20)->default('Open');
            $table->string('remark')->nullable();
            $table->string('PR_No', 20)->nullable();
            $table->string('poFiles', 30)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};
