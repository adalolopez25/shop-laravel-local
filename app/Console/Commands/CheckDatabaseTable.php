<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckDatabaseTable extends Command
{
    protected $signature = 'db:table-exists {table}';
    protected $description = 'Check if a table exists in the database';

    public function handle()
    {
        $table = $this->argument('table');

        try {
            $exists = DB::table('information_schema.tables')
                ->where('table_schema', 'public')
                ->where('table_name', $table)
                ->exists();

            return $exists ? 0 : 1;
        } catch (\Exception $e) {
            return 1;
        }
    }
}
