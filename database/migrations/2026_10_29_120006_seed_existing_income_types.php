<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('users')->pluck('id') as $userId) {
            foreach (['Salary', 'Sideline', 'Other Income'] as $name) {
                DB::table('income_types')->insertOrIgnore([
                    'user_id' => $userId,
                    'name' => $name,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        //
    }
};
