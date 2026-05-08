<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('lessons')) {
            return;
        }

        DB::table('lessons')->where('type', 'practice')->delete();

        DB::statement("ALTER TABLE lessons MODIFY COLUMN type ENUM('theory', 'lab') NOT NULL DEFAULT 'theory'");
    }

    public function down(): void
    {
        if (! Schema::hasTable('lessons')) {
            return;
        }

        DB::statement("ALTER TABLE lessons MODIFY COLUMN type ENUM('theory', 'practice', 'lab') NOT NULL DEFAULT 'theory'");
    }
};
