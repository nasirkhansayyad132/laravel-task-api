<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // <-- Important: Add this line

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * This method will drop the old check constraint and add a new one
     * that includes the 'overdue' status.
     */
    public function up(): void
    {
        // For PostgreSQL, constraints are often named `tablename_columnname_check`
        // We run these as raw statements because the Schema builder has limitations.
        DB::statement("ALTER TABLE tasks DROP CONSTRAINT tasks_status_check");

        DB::statement("ALTER TABLE tasks ADD CONSTRAINT tasks_status_check CHECK (status IN ('pending', 'in_progress', 'completed', 'overdue'))");
    }

    /**
     * Reverse the migrations.
     *
     * This will revert the status check constraint back to the original three values.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE tasks DROP CONSTRAINT tasks_status_check");
        
        DB::statement("ALTER TABLE tasks ADD CONSTRAINT tasks_status_check CHECK (status IN ('pending', 'in_progress', 'completed'))");
    }
};