<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TruncateTables extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:truncate-tables';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Truncate all tables except for services and the admin user.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if ($this->confirm('This will delete almost all data in your database. Are you sure you want to continue?')) {
            $this->info('Disabling foreign key checks...');
            Schema::disableForeignKeyConstraints();

            $tablesToIgnore = [
                'migrations',
                'services',
                'users',
                'password_reset_tokens',
                'failed_jobs',
                'jobs',
                'job_batches',
            ];

            $tables_in_db = DB::select('SHOW TABLES');
            $db_name_key = 'Tables_in_' . DB::getDatabaseName();
            $tables = array_map(fn($table) => $table->$db_name_key, $tables_in_db);

            foreach ($tables as $table) {
                if (in_array($table, $tablesToIgnore)) {
                    continue;
                }
                $this->info("Truncating table: {$table}");
                DB::table($table)->truncate();
            }

            $this->info('Deleting non-admin users...');
            // Assuming the admin user has an id of 1. Adjust if needed.
            DB::table('users')->where('id', '!=', 1)->delete();

            $this->info('Re-enabling foreign key checks...');
            Schema::enableForeignKeyConstraints();

            $this->info('All specified tables have been truncated successfully.');
        }
    }
}
