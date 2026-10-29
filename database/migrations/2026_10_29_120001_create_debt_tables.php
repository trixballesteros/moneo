<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('debt_accounts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('original_amount', 12, 2);
            $table->date('occurred_on');
            $table->timestamps();
            $table->index(['user_id', 'occurred_on']);
        });

        Schema::create('debt_payments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('debt_account_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->date('occurred_on');
            $table->string('note')->nullable();
            $table->timestamps();
            $table->index(['debt_account_id', 'occurred_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('debt_payments');
        Schema::dropIfExists('debt_accounts');
    }
};
