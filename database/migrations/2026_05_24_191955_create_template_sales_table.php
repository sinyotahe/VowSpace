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
        Schema::create('template_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained()->onDelete('cascade');
            $table->foreignId('seller_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('buyer_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('invitation_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('sale_amount', 10, 2);
            $table->decimal('platform_fee', 10, 2);
            $table->decimal('seller_earnings', 10, 2);
            $table->enum('status', ['pending', 'completed', 'refunded'])->default('completed');
            $table->timestamps();
            
            // Indexes for common queries
            $table->index(['seller_id', 'created_at']);
            $table->index(['template_id']);
            $table->index(['status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('template_sales');
    }
};
