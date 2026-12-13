<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $this->alignAutoIncrement('courses');
        $this->alignAutoIncrement('students');
    }

    public function down(): void
    {
        // Sequence alignment is not reversible without risking ID reuse.
    }

    private function alignAutoIncrement(string $table): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        $nextId = ((int) DB::table($table)->max('id')) + 1;

        DB::statement(sprintf('ALTER TABLE `%s` AUTO_INCREMENT = %d', $table, $nextId));
    }
};
