<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('name', 100)->default('Saldo Utama'); $table->decimal('initial_balance', 15, 2)->default(0);
            $table->string('currency', 10)->default('IDR'); $table->timestamps();
        });
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('name', 100); $table->enum('type', ['income', 'expense']); $table->string('icon', 50)->nullable();
            $table->string('color', 20)->nullable(); $table->boolean('is_default')->default(false); $table->timestamps();
            $table->index(['user_id', 'type']);
        });
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('message'); $table->enum('status', ['pending', 'processed', 'clarification', 'failed'])->default('pending');
            $table->text('response')->nullable(); $table->timestamps();
        });
        Schema::create('transactions', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('account_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('source_message_id')->nullable()->constrained('chat_messages')->nullOnDelete();
            $table->string('description'); $table->decimal('amount', 15, 2); $table->enum('type', ['income', 'expense']);
            $table->date('transaction_date'); $table->text('notes')->nullable(); $table->timestamps();
            $table->index(['user_id', 'transaction_date']);
        });
        Schema::create('budgets', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete(); $table->string('name', 100);
            $table->decimal('amount', 15, 2); $table->enum('period', ['weekly', 'monthly', 'yearly'])->default('monthly');
            $table->date('start_date'); $table->date('end_date')->nullable(); $table->timestamps();
        });
        Schema::create('saving_goals', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->string('name', 100);
            $table->decimal('target_amount', 15, 2); $table->decimal('current_amount', 15, 2)->default(0);
            $table->date('target_date')->nullable(); $table->enum('status', ['active', 'completed', 'cancelled'])->default('active'); $table->timestamps();
        });
        Schema::create('ai_insights', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->string('title', 150);
            $table->text('content'); $table->enum('insight_type', ['spending', 'saving', 'budget', 'general'])->default('general');
            $table->date('period_start')->nullable(); $table->date('period_end')->nullable(); $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_insights'); Schema::dropIfExists('saving_goals'); Schema::dropIfExists('budgets');
        Schema::dropIfExists('transactions'); Schema::dropIfExists('chat_messages'); Schema::dropIfExists('categories'); Schema::dropIfExists('accounts');
    }
};
