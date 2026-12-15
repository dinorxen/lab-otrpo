<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('action');
            $table->foreignId('country_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('fact_id')->nullable()->constrained('historical_facts')->cascadeOnDelete();
            $table->foreignId('friend_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['user_id', 'created_at']);
        });

        // Для старых записей известны автор и дата создания.
        DB::table('activities')->insertUsing(
            ['user_id', 'country_id', 'action', 'created_at'],
            DB::table('countries')->whereNotNull('user_id')->whereNotNull('created_at')
                ->selectRaw("user_id, id, 'country_created', created_at")
        );
        DB::table('activities')->insertUsing(
            ['user_id', 'country_id', 'fact_id', 'action', 'created_at'],
            DB::table('historical_facts')->whereNotNull('user_id')->whereNotNull('created_at')
                ->selectRaw("user_id, country_id, id, 'fact_added', created_at")
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
