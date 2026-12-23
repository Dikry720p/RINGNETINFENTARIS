<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_serials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained('materials')->restrictOnDelete();
            $table->string('serial_number', 120)->nullable()->unique();
            $table->string('mac_address', 50)->nullable()->unique();
            $table->enum('status', ['available', 'assigned', 'damaged', 'returned'])->default('available');
            $table->foreignId('stock_in_detail_id')->nullable()->constrained('stock_in_details')->nullOnDelete();
            $table->foreignId('material_outbound_detail_id')->nullable()->constrained('material_outbound_details')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_serials');
    }
};
