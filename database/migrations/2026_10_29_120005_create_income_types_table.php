<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('income_types', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'name']);
        });
        $users = DB::table('users')->pluck('id');
        foreach ($users as $userId) {
            DB::table('income_types')->insert([
                ['user_id' => $userId, 'name' => 'Salary', 'created_at' => now(), 'updated_at' => now()],
                ['user_id' => $userId, 'name' => 'Sideline', 'created_at' => now(), 'updated_at' => now()],
                ['user_id' => $userId, 'name' => 'Other Income', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('income_types');
    }
};
