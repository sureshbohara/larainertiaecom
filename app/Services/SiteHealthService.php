<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SiteHealthService
{
     public function getServerInfo(){
        return Cache::remember('server_info', now()->addHours(24), function () {
            return [
                'PHP Version' => phpversion(),
                'Server Architecture' => php_uname('m'),
                'Web Server' => $_SERVER['SERVER_SOFTWARE'],
                'PHP SAPI' => php_sapi_name(),
                'PHP Max Input Variables' => ini_get('max_input_vars'),
                'PHP Time Limit' => ini_get('max_execution_time'),
                'PHP Memory Limit' => ini_get('memory_limit'),
                'PHP Upload Max Filesize' => ini_get('upload_max_filesize'),
                'PHP Post Max Size' => ini_get('post_max_size'),
                'MySQL Version' => $this->getMySQLVersion(),
                'Database Charset' => 'utf8mb4',
                'Database Collation' => 'utf8mb4_unicode_520_ci',
                'Server Timezone' => date_default_timezone_get(),
                'Current Server Time' => now()->toDateTimeString(),
                'Site URL' => config('app.url'),
                'Is HTTPS Enabled' => $this->isHttpsEnabled(),
                'Is Multisite' => 'No',
                'Search Engine Discouraging' => config('app.discourage_search_engines', false) ? 'Yes' : 'No',
                'Comment Status' => config('app.default_comment_status', 'open'),
            ];
        });
    }

    public function getDirectorySizes(){
    return Cache::remember('directory_sizes', now()->addHours(1), function () {
        return [
            'base_path' => $this->getDirectorySize(base_path()), 
            'app' => $this->getDirectorySize(app_path()),
            'config' => $this->getDirectorySize(config_path()),
            'routes' => $this->getDirectorySize(base_path('routes')),
            'resources' => $this->getDirectorySize(resource_path()),
            'public' => $this->getDirectorySize(public_path()),
            'storage' => $this->getDirectorySize(storage_path()),
            'uploads' => $this->getDirectorySize(storage_path('app/public')),
            'views' => $this->getDirectorySize(resource_path('views')),
            'cache' => $this->getDirectorySize(storage_path('framework/cache')),
            'bootstrap_cache' => $this->getDirectorySize(storage_path('framework/views')),
            'node_modules' => $this->getDirectorySize(base_path('node_modules')),
            'vendor' => $this->getDirectorySize(base_path('vendor')),
            'database' => $this->getDirectorySize(database_path()),
        ];
    });
}


    public function getSiteHealthStatus(){
        return [
            'Site is online' => 'Yes',
            'Cache Enabled' => 'Yes',
            'Disk Space Usage' => $this->getDiskSpace(),
            'Required PHP Extensions' => $this->checkRequiredPHPExtensions(),
            'Database Connection' => $this->checkDatabaseConnection(),
            'Error Logging' => $this->isErrorLoggingEnabled(),
            'Last Backup' => $this->getLastBackupTime(),
        ];
    }

    public function getDiskSpaceChartData(){
    try {
        $diskHistoryFile = storage_path('app/disk_history.json');
        $totalSpace = disk_total_space(base_path());
        $freeSpace = disk_free_space(base_path());
        $usedSpace = $totalSpace - $freeSpace;
        $date = now()->format('Y-m-d');
        $history = [];
        if (file_exists($diskHistoryFile)) {
            $history = json_decode(file_get_contents($diskHistoryFile), true) ?? [];
        }
        if (!isset($history[$date])) {
            $history[$date] = $usedSpace;
            file_put_contents($diskHistoryFile, json_encode($history));
        }
        $history = array_slice($history, -7, 7, true);
        return [
            'labels' => array_keys($history), 
            'data' => array_values($history),   
            'colors' => ['rgba(75,192,192,0.4)'], 
        ];
    } catch (\Exception $e) {
        \Log::error('Disk chart error: ' . $e->getMessage());
        return [
            'labels' => [],
            'data' => [],
            'colors' => [],
        ];
    }
}


    private function getDirectorySize($dir){
        try {
            if (!is_dir($dir)) {
                return '0 B';
            }
            $size = 0;
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir)) as $file) {
                if ($file->isFile()) {
                    $size += $file->getSize();
                }
            }
            return $this->formatBytes($size);
        } catch (\Exception $e) {
            Log::error('Failed to calculate directory size for ' . $dir . ': ' . $e->getMessage());
            return 'Error calculating size';
        }
    }

    private function formatBytes($bytes, $precision = 2){
        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    private function getDiskSpace(){
        try {
            $totalSpace = disk_total_space(base_path());
            $freeSpace = disk_free_space(base_path());
            $usedSpace = $totalSpace - $freeSpace;
            return $this->formatBytes($usedSpace) . ' / ' . $this->formatBytes($totalSpace);
        } catch (\Exception $e) {
            Log::error('Failed to calculate disk space: ' . $e->getMessage());
            return 'Error calculating disk space';
        }
    }

    private function checkRequiredPHPExtensions(){
        $requiredExtensions = ['mbstring', 'openssl', 'pdo', 'curl'];
        $missingExtensions = array_filter($requiredExtensions, fn($ext) => !extension_loaded($ext));
        return empty($missingExtensions) ? 'All required extensions are installed.' : 'Missing: ' . implode(', ', $missingExtensions);
    }

    private function checkDatabaseConnection(){
        try {
            DB::connection()->getPdo();
            return 'Connected';
        } catch (\Exception $e) {
            Log::error('Database connection failed: ' . $e->getMessage());
            return 'Not connected';
        }
    }

    private function isErrorLoggingEnabled(){
        return ini_get('log_errors') ? 'Enabled' : 'Disabled';
    }

    private function getLastBackupTime(){
        $backupFilePath = storage_path('app/backup/last_backup.txt');
        return file_exists($backupFilePath) ? date('Y-m-d H:i:s', filemtime($backupFilePath)) : 'No backup file found';
    }

    private function isHttpsEnabled(){
        return (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'Yes' : 'No';
    }

    private function getMySQLVersion(){
        try {
            return DB::selectOne('SELECT VERSION() as version')->version;
        } catch (\Exception $e) {
            Log::error('Failed to retrieve MySQL version: ' . $e->getMessage());
            return 'Unknown';
        }
    }

}