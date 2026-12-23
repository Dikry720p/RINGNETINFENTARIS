<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tool_return_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('tool_loan_detail_id')->constrained('tool_loan_details')->restrictOnDelete();
            $table->foreignId('tool_id')->constrained('tools')->restrictOnDelete();
            $table->unsignedInteger('returned_qty');
            $table->enum('condition_on_return', ['baik', 'rusak_ringan', 'rusak_berat', 'perlu_kalibrasi'])->default('baik');
            $table->enum('verification_status', ['pending', 'approved', 'damaged', 'maintenance'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tool_return_details');
    }
};
