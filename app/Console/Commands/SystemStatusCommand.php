<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class SystemStatusCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system:status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check system health and record a status snapshot to storage/logs/system-status.log';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $checks = [];
        $hasFailure = false;

        // 1. App Environment
        $checks['app'] = [
            'status' => 'OK',
            'detail' => sprintf('%s (debug=%s, PHP %s)', config('app.env'), config('app.debug') ? 'true' : 'false', PHP_VERSION),
        ];

        // 2. Database Connection
        try {
            DB::connection()->getPdo();
            $dbName = DB::connection()->getDatabaseName();
            $checks['database'] = [
                'status' => 'OK',
                'detail' => sprintf('Connected (%s: %s)', config('database.default'), $dbName),
            ];
        } catch (Throwable $e) {
            $hasFailure = true;
            $checks['database'] = [
                'status' => 'ERROR',
                'detail' => $e->getMessage(),
            ];
        }

        // 3. Storage & Cache Writability
        $storageWritable = is_writable(storage_path('logs'));
        $cacheWritable = is_writable(base_path('bootstrap/cache'));
        if ($storageWritable && $cacheWritable) {
            $checks['permissions'] = [
                'status' => 'OK',
                'detail' => 'storage/logs and bootstrap/cache are writable',
            ];
        } else {
            $hasFailure = true;
            $checks['permissions'] = [
                'status' => 'ERROR',
                'detail' => sprintf(
                    'storage/logs=%s, bootstrap/cache=%s',
                    $storageWritable ? 'writable' : 'NOT writable',
                    $cacheWritable ? 'writable' : 'NOT writable'
                ),
            ];
        }

        // 4. Overall Status & Log Entry
        $overall = $hasFailure ? 'DEGRADED' : 'HEALTHY';
        $logPayload = [
            'overall' => $overall,
            'checks' => $checks,
        ];

        if ($hasFailure) {
            Log::channel('system_status')->error('SYSTEM HEALTH CHECK: DEGRADED', $logPayload);
        } else {
            Log::channel('system_status')->info('SYSTEM HEALTH CHECK: HEALTHY', $logPayload);
        }

        $rows = [];
        foreach ($checks as $name => $result) {
            $rows[] = [ucfirst($name), $result['status'], $result['detail']];
        }

        $this->table(['Component', 'Status', 'Details'], $rows);
        $this->line('Logged to: ' . storage_path('logs/system-status.log'));

        return $hasFailure ? self::FAILURE : self::SUCCESS;
    }
}
