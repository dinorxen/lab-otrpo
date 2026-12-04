<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            return;
        }

        // SQLite recreates the index without its filter when the foreign key is added.
        DB::statement('DROP INDEX IF EXISTS countries_active_name_key_unique');
        DB::statement('CREATE UNIQUE INDEX countries_active_name_key_unique ON countries (name_key) WHERE deleted_at IS NULL');
    }

    public function down(): void
    {
        // Keep the intended uniqueness rule from the original name-key migration.
    }
};
