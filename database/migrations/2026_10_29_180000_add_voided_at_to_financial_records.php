<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table): void {
            $table->timestamp('voided_at')->nullable()->after('note');
        });

        Schema::table('savings_entries', function (Blueprint $table): void {
            $table->timestamp('voided_at')->nullable()->after('note');
        });

        Schema::table('debt_payments', function (Blueprint $table): void {
            $table->timestamp('voided_at')->nullable()->after('note');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table): void {
            $table->dropColumn('voided_at');
        });

        Schema::table('savings_entries', function (Blueprint $table): void {
            $table->dropColumn('voided_at');
        });

        Schema::table('debt_payments', function (Blueprint $table): void {
            $table->dropColumn('voided_at');
        });
    }
};
