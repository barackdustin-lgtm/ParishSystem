<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use ZipArchive;

class BackupController extends Controller
{
    /**
     * 📦 FULL SYSTEM BACKUP (DATABASE + FILES + ZIP)
     */
    public function export()
    {
        $fileName = 'parish_backup_' . date('Y_m_d_H_i_s');
        $basePath = storage_path("app/backups/$fileName");

        // Create backup folder
        if (!File::exists($basePath)) {
            File::makeDirectory($basePath, 0777, true);
        }

        /*
        |--------------------------------------------------------------------------
        | 1. DATABASE BACKUP (PURE LARAVEL - NO mysqldump needed)
        |--------------------------------------------------------------------------
        */
        $dbFile = $basePath . '/database.sql';

        $tables = DB::select('SHOW TABLES');
        $databaseName = env('DB_DATABASE');
        $key = "Tables_in_$databaseName";

        $sql = "";

        foreach ($tables as $table) {

            $tableName = $table->$key;

            $rows = DB::table($tableName)->get();

            $sql .= "\n\n-- ======================\n";
            $sql .= "-- TABLE: $tableName\n";
            $sql .= "-- ======================\n\n";

            foreach ($rows as $row) {

                $values = [];

                foreach ((array) $row as $value) {
                    $values[] = is_null($value)
                        ? "NULL"
                        : "'" . addslashes($value) . "'";
                }

                $sql .= "INSERT INTO `$tableName` VALUES (" . implode(',', $values) . ");\n";
            }
        }

        File::put($dbFile, $sql);

        /*
        |--------------------------------------------------------------------------
        | 2. COPY STORAGE FILES (uploads, receipts, etc)
        |--------------------------------------------------------------------------
        */
        $storageSource = storage_path('app/public');
        $storageDest = $basePath . '/storage';

        if (File::exists($storageSource)) {
            $this->copyFolder($storageSource, $storageDest);
        }

        /*
        |--------------------------------------------------------------------------
        | 3. SYSTEM INFO FILE
        |--------------------------------------------------------------------------
        */
        File::put($basePath . '/backup_info.json', json_encode([
            'app_name' => env('APP_NAME'),
            'date' => now(),
            'database' => env('DB_DATABASE'),
            'type' => 'full_backup'
        ], JSON_PRETTY_PRINT));

        /*
        |--------------------------------------------------------------------------
        | 4. CREATE ZIP FILE
        |--------------------------------------------------------------------------
        */
        $zipFile = storage_path("app/backups/$fileName.zip");

        $zip = new ZipArchive;

        if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {

            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($basePath),
                \RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($files as $file) {

                if (!$file->isDir()) {

                    $filePath = $file->getRealPath();
                    $relativePath = substr($filePath, strlen($basePath) + 1);

                    $zip->addFile($filePath, $relativePath);
                }
            }

            $zip->close();
        }

        return response()->download($zipFile)->deleteFileAfterSend(true);
    }

    /**
     * 📥 RESTORE VIEW
     */
    public function import()
    {
        return view('admin.backup.import');
    }

    /**
     * 📥 RESTORE FULL SYSTEM FROM ZIP
     */
    public function importStore(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file'
        ]);

        $file = $request->file('backup_file');

        $extractPath = storage_path('app/backups/restore_' . time());

        File::makeDirectory($extractPath, 0777, true);

        /*
        |--------------------------------------------------------------------------
        | 1. EXTRACT ZIP
        |--------------------------------------------------------------------------
        */
        $zip = new ZipArchive;

        if ($zip->open($file->getRealPath()) === TRUE) {
            $zip->extractTo($extractPath);
            $zip->close();
        }

        /*
        |--------------------------------------------------------------------------
        | 2. RESTORE DATABASE
        |--------------------------------------------------------------------------
        */
        $dbFile = $this->findFile($extractPath, 'database.sql');

        if ($dbFile) {
            $sql = File::get($dbFile);
            DB::unprepared($sql);
        }

        /*
        |--------------------------------------------------------------------------
        | 3. RESTORE FILES
        |--------------------------------------------------------------------------
        */
        $storageBackup = $extractPath . '/storage';
        $storageTarget = storage_path('app/public');

        if (File::exists($storageBackup)) {
            $this->copyFolder($storageBackup, $storageTarget);
        }

        return back()->with('success', 'Full system restored successfully!');
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    private function copyFolder($src, $dst)
    {
        if (!File::exists($dst)) {
            File::makeDirectory($dst, 0777, true);
        }

        foreach (scandir($src) as $file) {

            if ($file === '.' || $file === '..') continue;

            $srcFile = $src . '/' . $file;
            $dstFile = $dst . '/' . $file;

            if (is_dir($srcFile)) {
                $this->copyFolder($srcFile, $dstFile);
            } else {
                copy($srcFile, $dstFile);
            }
        }
    }

    private function findFile($dir, $filename)
    {
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir)
        );

        foreach ($iterator as $file) {
            if (basename($file) === $filename) {
                return $file->getRealPath();
            }
        }

        return null;
    }
}