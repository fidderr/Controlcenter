<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MigrateFresh extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:fix';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix for migrate:fresh for multiple databases';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $db = $this->laravel['db'];

        $db->getSchemaBuilder()->disableForeignKeyConstraints();

        $this->info(PHP_EOL . hex2bin('28e295afc2b0e296a1c2b0efbc89e295afefb8b520e294bbe29481e294bb') . PHP_EOL);

        $databases = [
            env('DB_BASICALL'),
            env('DB_ORGANIZE'),
            env('DB_PROJECTEN'),
            env('DB_TEMP'),
            env('DB_ASTERISK'),
            env('DB_ASTERISKCDRDB'),
        ];

        foreach ($databases as $dbName) {

            $tables = $db->select("SHOW TABLES IN `{$dbName}`");
            $tables = array_column($tables, 'Tables_in_' . $dbName);

            $tables = array_map(function ($table) use ($dbName) {
                return '`' . $dbName . '`.`' . $table . '`';
            }, $tables);


            foreach ($tables as $table) {
                $db->statement("DROP TABLE {$table}");
                $this->info('Dropped ' . str_replace('`', '', $table));
            }
        }

        $db->getSchemaBuilder()->enableForeignKeyConstraints();
        $this->call('migrate:fresh', ['--seed' => true]);
    }
}
