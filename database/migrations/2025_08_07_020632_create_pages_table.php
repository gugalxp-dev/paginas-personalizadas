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
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('token')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('theme')->default('default');
            $table->string('user_name');
            $table->string('user_email');
            $table->enum('status', ['draft', 'paid', 'published'])->default('draft');
            $table->decimal('amount', 8, 2)->default(0);
            $table->string('payment_status')->default('pending');
            $table->string('payment_id')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->json('settings')->nullable(); // Para configurações extras
            $table->timestamps();
            
            $table->index(['token']);
            $table->index(['user_email']);
            $table->index(['status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
