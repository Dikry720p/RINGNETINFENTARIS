<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tools', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name', 150);
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('brand', 100)->nullable();
            $table->string('model_type', 100)->nullable();
            $table->string('serial_number', 120)->nullable()->index();
            $table->unsignedInteger('total_qty')->default(0);
            $table->unsignedInteger('available_qty')->default(0);
            $table->unsignedInteger('borrowed_qty')->default(0);
            $table->unsignedInteger('damaged_qty')->default(0);
            $table->unsignedInteger('maintenance_qty')->default(0);
            $table->enum('condition', ['baik', 'rusak_ringan', 'rusak_berat', 'perlu_kalibrasi'])->default('baik');
            $table->enum('availability_status', ['tersedia', 'dipinjam', 'rusak', 'dalam_perawatan'])->default('tersedia');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tools');
    }
};
