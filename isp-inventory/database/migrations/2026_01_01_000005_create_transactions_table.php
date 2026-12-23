<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->enum('type', ['outbound', 'return'])->default('outbound');
            $table->enum('status', [
                'submitted',
                'partially_returned',
                'completed',
                'pending_verification',
                'verified',
                'cancelled',
            ])->default('submitted');
            $table->string('team_name', 100)->nullable();
            $table->string('client_ip', 45)->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('transacted_at');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
