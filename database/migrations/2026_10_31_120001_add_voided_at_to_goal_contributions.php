<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('goal_contributions', function (Blueprint $table): void {
            $table->timestamp('voided_at')->nullable()->after('note');
        });
    }

    public function down(): void
    {
        Schema::table('goal_contributions', fn (Blueprint $table) => $table->dropColumn('voided_at'));
    }
};
