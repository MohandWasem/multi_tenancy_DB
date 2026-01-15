<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

class TenantDatabaseService
{
    public function createDB($tenant)
    {
        DB::statement("CREATE DATABASE " . $tenant->database);
    }

    public function connectToDB($tenant)
    {
        // dump(DB::connection()->getDatabaseName());
        // dump($tenant->database);
        config([
            'database.connections.tenant.database' => $tenant->database,
        ]);

        DB::purge('tenant'); // Clear the existing connection
        DB::reconnect('tenant'); // Reconnect to the tenant database
        Config::set('database.default', 'tenant');
        dump(DB::connection()->getDatabaseName());
    }

    public function migrateTenantDB($tenant)
    {
        Artisan::call('migrate', [
            '--path' => '/database/migrations/tenant',
        ]);
    }
}