<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BackupController extends Controller
{
    /**
     * Export complete database as .sql file
     */
    public function export()
    {
        $dbName = env('DB_DATABASE', 'mobipos');
        $fileName = 'mobipos_backup_' . date('Y_m_d_H_i_s') . '.sql';

        if (DB::getDriverName() === 'sqlite') {
            $dumpOutput = $this->generateSqliteDump();
        } else {
            $dumpOutput = $this->runMysqldump($dbName);

            if (empty($dumpOutput)) {
                $dumpOutput = $this->generatePhpSqlDump();
            }
        }

        return response($dumpOutput, 200, [
            'Content-Type'        => 'application/sql',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }

    /**
     * Restore database from uploaded .sql or .json backup file
     */
    public function import(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file',
        ]);

        $file = $request->file('backup_file');
        $extension = strtolower($file->getClientOriginalExtension());
        $fileContent = file_get_contents($file->getRealPath());

        if ($extension === 'sql') {
            try {
                $isMysql = DB::getDriverName() === 'mysql';
                if ($isMysql) {
                    DB::unprepared("SET FOREIGN_KEY_CHECKS=0;\n" . $fileContent . "\nSET FOREIGN_KEY_CHECKS=1;");
                } else {
                    DB::unprepared("PRAGMA foreign_keys = OFF;\n" . $fileContent . "\nPRAGMA foreign_keys = ON;");
                }
                return response()->json(['message' => 'SQL Backup restored successfully.']);
            } catch (\Throwable $e) {
                return response()->json(['message' => 'Failed to restore SQL backup: ' . $e->getMessage()], 500);
            }
        }

        // Fallback for legacy .json backup files
        $data = json_decode($fileContent, true);
        if (!$data || !is_array($data)) {
            return response()->json(['message' => 'Invalid backup file format.'], 400);
        }

        $userId = Auth::id();
        $isMysql = DB::getDriverName() === 'mysql';

        try {
            if ($isMysql) {
                DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            } else {
                DB::statement('PRAGMA foreign_keys = OFF;');
            }

            DB::beginTransaction();

            $this->cleanUserData($userId);
            $this->insertBackupData($data, $userId);

            DB::commit();

            return response()->json(['message' => 'Backup restored successfully.']);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed to restore backup: ' . $e->getMessage()], 500);
        } finally {
            if ($isMysql) {
                DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            } else {
                DB::statement('PRAGMA foreign_keys = ON;');
            }
        }
    }

    /**
     * Restore backup from the login page (Public)
     */
    public function importPublic(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file',
        ]);

        $file = $request->file('backup_file');
        $extension = strtolower($file->getClientOriginalExtension());
        $fileContent = file_get_contents($file->getRealPath());

        if ($extension === 'sql') {
            try {
                $isMysql = DB::getDriverName() === 'mysql';
                if ($isMysql) {
                    DB::unprepared("SET FOREIGN_KEY_CHECKS=0;\n" . $fileContent . "\nSET FOREIGN_KEY_CHECKS=1;");
                } else {
                    DB::unprepared("PRAGMA foreign_keys = OFF;\n" . $fileContent . "\nPRAGMA foreign_keys = ON;");
                }

                $user = \App\Models\User::first();
                if ($user) {
                    Auth::login($user);
                }

                return response()->json(['message' => 'SQL Backup restored and logged in successfully.']);
            } catch (\Throwable $e) {
                return response()->json(['message' => 'Failed to restore SQL backup: ' . $e->getMessage()], 500);
            }
        }

        $data = json_decode($fileContent, true);
        if (!$data || !is_array($data) || empty($data['user'])) {
            return response()->json(['message' => 'Invalid backup file format or missing user data.'], 400);
        }

        $isMysql = DB::getDriverName() === 'mysql';

        try {
            if ($isMysql) {
                DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            } else {
                DB::statement('PRAGMA foreign_keys = OFF;');
            }

            DB::beginTransaction();

            $userData = (array)$data['user'];
            $existingUser = \App\Models\User::where('email', $userData['email'])->first();

            if ($existingUser) {
                $userId = $existingUser->id;
                $existingUser->update([
                    'name'     => $userData['name'],
                    'password' => $userData['password'],
                ]);
            } else {
                DB::table('users')->insert($userData);
                $userId = $userData['id'] ?? DB::getPdo()->lastInsertId();
            }

            $this->cleanUserData($userId);
            $this->insertBackupData($data, $userId);

            DB::commit();

            $user = \App\Models\User::find($userId);
            if ($user) {
                Auth::login($user);
            }

            return response()->json(['message' => 'Backup restored and logged in successfully.']);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed to restore backup: ' . $e->getMessage()], 500);
        } finally {
            if ($isMysql) {
                DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            } else {
                DB::statement('PRAGMA foreign_keys = ON;');
            }
        }
    }

    private function runMysqldump($dbName)
    {
        $mysqldumpPaths = [
            'mysqldump',
            'C:\\xampp\\mysql\\bin\\mysqldump.exe',
            'D:\\xampp\\mysql\\bin\\mysqldump.exe',
        ];

        $user = env('DB_USERNAME', 'root');
        $pass = env('DB_PASSWORD', '');
        $host = env('DB_HOST', '127.0.0.1');
        $port = env('DB_PORT', '3306');
        $passPart = !empty($pass) ? " -p\"$pass\"" : "";

        foreach ($mysqldumpPaths as $path) {
            $cmd = "\"$path\" -h $host -P $port -u $user$passPart $dbName 2>NUL";
            $output = @shell_exec($cmd);
            if (!empty($output) && strpos($output, 'CREATE TABLE') !== false) {
                return $output;
            }
        }

        return null;
    }

    private function generatePhpSqlDump()
    {
        $tables = DB::select('SHOW TABLES');
        $dbName = env('DB_DATABASE', 'mobipos');
        $tableKey = 'Tables_in_' . $dbName;

        $sql = "-- MobiPOS SQL Dump (Generated by PHP)\n";
        $sql .= "-- Generated at: " . date('Y-m-d H:i:s') . "\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $tObj) {
            $tbl = isset($tObj->$tableKey) ? $tObj->$tableKey : array_values((array)$tObj)[0];

            $createTable = DB::select("SHOW CREATE TABLE `$tbl`");
            $createSql = isset($createTable[0]->{'Create Table'}) ? $createTable[0]->{'Create Table'} : array_values((array)$createTable[0])[1];

            $sql .= "DROP TABLE IF EXISTS `$tbl`;\n";
            $sql .= $createSql . ";\n\n";

            $rows = DB::table($tbl)->get();
            if ($rows->count() > 0) {
                foreach ($rows->chunk(100) as $chunk) {
                    $values = [];
                    foreach ($chunk as $row) {
                        $rowArr = (array)$row;
                        $escapedValues = array_map(function ($val) {
                            if (is_null($val)) return 'NULL';
                            return "'" . addslashes((string)$val) . "'";
                        }, array_values($rowArr));
                        $values[] = "(" . implode(', ', $escapedValues) . ")";
                    }
                    $sql .= "INSERT INTO `$tbl` VALUES\n" . implode(",\n", $values) . ";\n\n";
                }
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
        return $sql;
    }

    /**
     * Full SQLite dump (schema + data) that restores through import() on an offline install.
     */
    private function generateSqliteDump()
    {
        $pdo = DB::connection()->getPdo();

        $sql = "-- MobiPOS SQLite Dump
";
        $sql .= "-- Generated at: " . date('Y-m-d H:i:s') . "
";
        $sql .= "BEGIN TRANSACTION;

";

        $tables = DB::select("SELECT name, sql FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name");

        foreach ($tables as $table) {
            $tbl = $table->name;
            $quotedTable = '"' . str_replace('"', '""', $tbl) . '"';

            $sql .= "DROP TABLE IF EXISTS $quotedTable;
";
            $sql .= $table->sql . ";

";

            foreach (DB::table($tbl)->cursor() as $row) {
                $values = array_map(function ($val) use ($pdo) {
                    if (is_null($val)) return 'NULL';
                    if (is_int($val) || is_float($val)) return (string) $val;
                    return $pdo->quote((string) $val);
                }, array_values((array) $row));

                $sql .= "INSERT INTO $quotedTable VALUES (" . implode(', ', $values) . ");
";
            }
            $sql .= "
";
        }

        $indexes = DB::select("SELECT sql FROM sqlite_master WHERE type = 'index' AND sql IS NOT NULL");
        foreach ($indexes as $index) {
            $sql .= $index->sql . ";
";
        }

        $sql .= "
COMMIT;
";
        return $sql;
    }

    private function cleanUserData($userId)
    {
        $orderIds = DB::table('orders')->where('user_id', $userId)->pluck('id');
        DB::table('order_items')->whereIn('order_id', $orderIds)->delete();

        if (Schema::hasTable('installments')) {
            $instIds = DB::table('installments')->where('user_id', $userId)->pluck('id');
            if (Schema::hasTable('installment_payments')) {
                DB::table('installment_payments')->whereIn('installment_id', $instIds)->delete();
            }
            DB::table('installments')->where('user_id', $userId)->delete();
        }

        $prodIds = DB::table('products')->where('user_id', $userId)->pluck('id');
        if (Schema::hasTable('product_stock_units')) {
            DB::table('product_stock_units')->whereIn('product_id', $prodIds)->delete();
        }
        if (Schema::hasTable('product_variations')) {
            DB::table('product_variations')->whereIn('product_id', $prodIds)->delete();
        }
        if (Schema::hasTable('product_addon_prices')) {
            DB::table('product_addon_prices')->whereIn('product_id', $prodIds)->delete();
        }

        $poIds = DB::table('purchase_orders')->where('user_id', $userId)->pluck('id');
        DB::table('purchase_order_items')->whereIn('purchase_order_id', $poIds)->delete();

        if (Schema::hasTable('customer_ledgers')) {
            DB::table('customer_ledgers')->where('user_id', $userId)->delete();
        }

        $directTables = [
            'customers', 'products', 'variations', 'addons', 'categories',
            'sales', 'orders', 'expenses', 'purchase_orders',
            'store_settings', 'invoice_settings', 'staff'
        ];

        foreach ($directTables as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->where('user_id', $userId)->delete();
            }
        }
    }

    private function insertBackupData(array $data, $userId)
    {
        $directTables = [
            'categories', 'variations', 'addons', 'customers',
            'products', 'sales', 'orders', 'expenses', 'purchase_orders',
            'store_settings', 'invoice_settings', 'staff',
            'installments', 'customer_ledgers'
        ];

        foreach ($directTables as $table) {
            if (!empty($data[$table]) && Schema::hasTable($table)) {
                $rows = $data[$table];
                foreach ($rows as &$row) {
                    if (is_array($row) && array_key_exists('user_id', $row)) {
                        $row['user_id'] = $userId;
                    }
                }
                $this->chunkInsert($table, $rows);
            }
        }

        $childTables = [
            'order_items', 'product_stock_units', 'product_variations',
            'product_addon_prices', 'installment_payments', 'purchase_order_items'
        ];

        foreach ($childTables as $table) {
            if (!empty($data[$table]) && Schema::hasTable($table)) {
                $this->chunkInsert($table, $data[$table]);
            }
        }
    }

    private function chunkInsert($table, array $rows)
    {
        foreach (array_chunk($rows, 50) as $chunk) {
            $chunkData = array_map(function ($item) {
                return (array) $item;
            }, $chunk);
            DB::table($table)->insert($chunkData);
        }
    }
}
