<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tool_loan_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('tool_id')->constrained('tools')->restrictOnDelete();
            $table->unsignedInteger('borrowed_qty');
            $table->unsignedInteger('returned_qty')->default(0);
            $table->enum('condition_on_loan', ['baik', 'rusak_ringan', 'rusak_berat', 'perlu_kalibrasi'])->default('baik');
            $table->enum('status', ['borrowed', 'partial', 'returned'])->default('borrowed');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tool_loan_details');
    }
};
