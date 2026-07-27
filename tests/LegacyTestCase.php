<?php

namespace Tests;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PDOException;

/**
 * Base for tests of the legacy-schema models.
 *
 * The legacy models are pinned to the `legacy` connection (real MySQL DDL: enums, latin1), which
 * SQLite cannot run — so these tests need a real MySQL database. This points the legacy
 * connection at a throwaway `hr_legacy_test` schema, builds it from the legacy migrations once,
 * and wraps each test in a transaction so nothing persists. If MySQL is unreachable the test is
 * skipped rather than failed, so the SQLite suite still runs anywhere.
 */
abstract class LegacyTestCase extends TestCase
{
    protected string $legacyTestDatabase = 'hr_legacy_test';

    private static bool $schemaReady = false;

    protected function setUp(): void
    {
        parent::setUp();

        $this->useLegacyTestDatabase();
        $this->ensureSchema();

        DB::connection('legacy')->beginTransaction();
    }

    protected function tearDown(): void
    {
        if (self::$schemaReady) {
            DB::connection('legacy')->rollBack();
        }

        parent::tearDown();
    }

    /**
     * Repoint the legacy connection at the test schema, creating it if the server is reachable.
     */
    private function useLegacyTestDatabase(): void
    {
        config(['database.connections.legacy.database' => $this->legacyTestDatabase]);
        DB::purge('legacy');

        try {
            $root = DB::connection('legacy')->getConfig();
            $pdo = new \PDO(
                "mysql:host={$root['host']};port={$root['port']}",
                $root['username'],
                $root['password'],
            );
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$this->legacyTestDatabase}` CHARACTER SET utf8mb4");
        } catch (PDOException $e) {
            $this->markTestSkipped('Legacy MySQL server not reachable: '.$e->getMessage());
        }
    }

    /**
     * Build the legacy schema in the test database once per process. `migrate` only applies
     * pending migrations, so this is cheap after the first run and picks up new ones (e.g. the
     * password-reset tokens table) without a manual rebuild.
     */
    private function ensureSchema(): void
    {
        if (self::$schemaReady) {
            return;
        }

        try {
            Schema::connection('legacy')->hasTable('migrations');
        } catch (PDOException $e) {
            $this->markTestSkipped('Legacy MySQL server not reachable: '.$e->getMessage());
        }

        Artisan::call('migrate', [
            '--path' => 'database/migrations/legacy',
            '--database' => 'legacy',
            '--force' => true,
        ]);

        self::$schemaReady = true;
    }
}
