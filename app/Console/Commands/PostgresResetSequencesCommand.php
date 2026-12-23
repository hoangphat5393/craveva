<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PostgresResetSequencesCommand extends Command
{
    protected $signature = 'db:pgsql-reset-sequences {--schema=public : PostgreSQL schema name}';

    protected $description = 'Reset all PostgreSQL serial/identity sequences to COALESCE(MAX(col), 1) after data migration';

    public function handle(): int
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            $this->warn('Current DB connection is not pgsql (driver: '.DB::connection()->getDriverName().'). Skipping.');

            return self::SUCCESS;
        }

        $schema = (string) $this->option('schema');

        $rows = DB::select(
            "SELECT
                t.relname AS table_name,
                a.attname AS column_name,
                pg_get_serial_sequence(format('%I.%I', n.nspname, t.relname), a.attname) AS seq_name
             FROM pg_class t
             JOIN pg_namespace n ON n.oid = t.relnamespace
             JOIN pg_attribute a ON a.attrelid = t.oid
             WHERE n.nspname = ?
               AND t.relkind = 'r'
               AND a.attnum > 0
               AND NOT a.attisdropped
               AND pg_get_serial_sequence(format('%I.%I', n.nspname, t.relname), a.attname) IS NOT NULL",
            [$schema]
        );

        $updated = 0;

        foreach ($rows as $row) {
            $table = str_replace('"', '""', (string) $row->table_name);
            $col = str_replace('"', '""', (string) $row->column_name);
            $safeSchema = str_replace('"', '""', $schema);
            $seq = (string) $row->seq_name;

            $max = DB::selectOne("SELECT COALESCE(MAX(\"{$col}\"), 0) AS max_id FROM \"{$safeSchema}\".\"{$table}\"");
            $maxId = (int) ($max->max_id ?? 0);

            if ($maxId > 0) {
                DB::select('SELECT setval(?, ?, true)', [$seq, $maxId]);
            } else {
                DB::select('SELECT setval(?, 1, false)', [$seq]);
            }

            $updated++;
        }

        $this->info("Reset {$updated} PostgreSQL sequence(s) in schema '{$schema}'.");

        return self::SUCCESS;
    }
}
