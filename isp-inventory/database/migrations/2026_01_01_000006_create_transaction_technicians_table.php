<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_technicians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('technician_id')->constrained('technicians')->restrictOnDelete();
            $table->boolean('is_submitter')->default(false);
            $table->timestamps();

            $table->unique(['transaction_id', 'technician_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_technicians');
    }
};
