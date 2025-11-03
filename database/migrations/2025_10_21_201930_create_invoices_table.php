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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number');
            $table->foreignId('car_id')->constrained()->cascadeOnDelete();
            $table->date('invoice_date');
            $table->float('total_with_excluded');
            $table->float('total_without_excluded');
            $table->foreignId('created_by')->constrained('users')->noActionOnDelete();
            $table->integer('parts_count')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
