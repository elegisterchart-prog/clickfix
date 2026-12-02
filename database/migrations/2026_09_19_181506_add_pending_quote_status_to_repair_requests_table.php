<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        // Remove the old CHECK constraint (if present) and add a new one that includes 'pending_quote'.
        // This uses raw SQL so it works reliably across the Postgres setup used in production.
        DB::statement('ALTER TABLE repair_requests DROP CONSTRAINT IF EXISTS repair_requests_status_check;');
        DB::statement("ALTER TABLE repair_requests ADD CONSTRAINT repair_requests_status_check CHECK (status IN ('open','in_progress','closed','pending_quote'));");
    }

    public function down()
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        // Revert to the original constraint (open, in_progress, closed)
        DB::statement('ALTER TABLE repair_requests DROP CONSTRAINT IF EXISTS repair_requests_status_check;');
        DB::statement("ALTER TABLE repair_requests ADD CONSTRAINT repair_requests_status_check CHECK (status IN ('open','in_progress','closed'));");
    }
};
