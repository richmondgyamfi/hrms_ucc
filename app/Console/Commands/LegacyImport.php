<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use PDO;
use Throwable;

/**
 * Loads the real production data into the legacy schema from the gitignored dump.
 *
 * The dump holds real staff PII, so it is never committed (see .gitignore). This command reads
 * it locally, skips the DDL — the migrations in database/migrations/legacy own the schema — and
 * replays only the data statements into the `legacy` connection.
 *
 * It runs through the app's own PDO connection rather than the mysql client: the dev server's
 * root account uses mysql_native_password, which the MySQL 9 client cannot load, but PDO's
 * mysqlnd handles it. Every insert in the dump is a single line ending in ";", so lines are
 * batched into multi-statement executes for speed (~575k rows one at a time would crawl).
 */
class LegacyImport extends Command
{
    protected $signature = 'legacy:import
        {--dump=database/dumps/hr_dev.sql : Path to the production dump}
        {--fresh : Rebuild the legacy schema (migrate:fresh) before loading}
        {--batch=500 : Inserts per multi-statement execute}';

    protected $description = 'Load the real production data into the legacy schema from the gitignored dump';

    public function handle(): int
    {
        $dump = base_path($this->option('dump'));

        if (! is_file($dump)) {
            $this->error("Dump not found at {$dump}.");
            $this->line('The dump is gitignored and must be placed locally — it holds real PII and is never committed.');

            return self::FAILURE;
        }

        if (Config::get('database.connections.legacy') === null) {
            $this->error('No `legacy` database connection is configured.');

            return self::FAILURE;
        }

        if ($this->option('fresh')) {
            $this->info('Rebuilding the legacy schema…');
            $this->call('migrate:fresh', [
                '--path' => 'database/migrations/legacy',
                '--database' => 'legacy',
                '--force' => true,
            ]);
        }

        $database = Config::get('database.connections.legacy.database');
        $this->info("Loading data into {$database}…");

        try {
            $inserted = $this->replay($dump, (int) $this->option('batch'));
        } catch (Throwable $e) {
            $this->error('Import failed: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->newLine();
        $this->info("Done — replayed {$inserted} insert statements.");
        $this->report($database);

        return self::SUCCESS;
    }

    /**
     * Stream the dump, skip DDL, and replay the inserts in batches. Returns the count replayed.
     */
    private function replay(string $dump, int $batchSize): int
    {
        $pdo = DB::connection('legacy')->getPdo();
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        $pdo->exec('SET UNIQUE_CHECKS = 0');

        $in = fopen($dump, 'r');
        $inCreate = false;
        $batch = [];
        $count = 0;

        $bar = $this->output->createProgressBar();
        $bar->setFormat(' %current% inserts [%bar%] %elapsed%');

        $flush = function () use ($pdo, &$batch): void {
            if ($batch === []) {
                return;
            }
            $pdo->exec(implode("\n", $batch));
            $batch = [];
        };

        while (($line = fgets($in)) !== false) {
            if ($inCreate) {
                if (preg_match('/^\)\s*ENGINE=.*;\s*$/', $line)) {
                    $inCreate = false;
                }

                continue;
            }

            if (str_starts_with($line, 'CREATE TABLE ')) {
                $inCreate = true;

                continue;
            }

            if (! str_starts_with($line, 'INSERT INTO ')) {
                continue;
            }

            $batch[] = rtrim($line);
            $count++;

            if (count($batch) >= $batchSize) {
                $flush();
                $bar->setProgress($count);
            }
        }

        $flush();
        fclose($in);
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
        $pdo->exec('SET UNIQUE_CHECKS = 1');
        $bar->finish();

        return $count;
    }

    private function report(string $database): void
    {
        // information_schema.table_rows is an estimate for InnoDB, so count the tables that matter.
        $core = ['staff', 'user', 'unit', 'unit_head', 'job', 'scale', 'leave_type', 'leave_balance', 'titles', 'promotion', 'staff_rel'];

        $rows = [];
        foreach ($core as $table) {
            try {
                $n = DB::connection('legacy')->table($table)->count();
                $rows[] = [$table, number_format($n)];
            } catch (Throwable) {
                $rows[] = [$table, 'n/a'];
            }
        }

        $this->newLine();
        $this->info("Row counts in {$database} (exact):");
        $this->table(['Table', 'Rows'], $rows);
    }
}
