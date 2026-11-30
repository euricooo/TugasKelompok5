
<?php

/**
 * Membuat dump SQL menggunakan PDO.
 * Tidak membutuhkan mysqldump atau akses command line.
 */
function create_database_backup(PDO $pdo, string $outputFile): void
{
    $handle = fopen($outputFile, 'wb');

    if ($handle === false) {
        throw new RuntimeException('File backup tidak dapat dibuat.');
    }

    try {
        fwrite($handle, "-- SIKBD Database Backup\n");
        fwrite($handle, "-- Dibuat: " . date('Y-m-d H:i:s') . "\n");
        fwrite($handle, "SET FOREIGN_KEY_CHECKS=0;\n\n");

        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

        foreach ($tables as $table) {
            $safeTable = str_replace('`', '``', $table);

            $create = $pdo->query(
                "SHOW CREATE TABLE `$safeTable`"
            )->fetch(PDO::FETCH_ASSOC);

            if (!$create) {
                continue;
            }

            $createSql = $create['Create Table'];

            fwrite($handle, "-- Struktur tabel: `$safeTable`\n");
            fwrite($handle, "DROP TABLE IF EXISTS `$safeTable`;\n");
            fwrite($handle, $createSql . ";\n\n");

            $rows = $pdo->query(
                "SELECT * FROM `$safeTable`",
                PDO::FETCH_ASSOC
            );

            while ($row = $rows->fetch(PDO::FETCH_ASSOC)) {
                $columns = array_map(
                    fn($column) => '`' . str_replace('`', '``', $column) . '`',
                    array_keys($row)
                );

                $values = [];

                foreach ($row as $value) {
                    if ($value === null) {
                        $values[] = 'NULL';
                    } else {
                        $values[] = $pdo->quote((string) $value);
                    }
                }

                $sql = "INSERT INTO `$safeTable` (" .
                    implode(', ', $columns) .
                    ") VALUES (" .
                    implode(', ', $values) .
                    ");\n";

                fwrite($handle, $sql);
            }

            fwrite($handle, "\n");
        }

        fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
    } finally {
        fclose($handle);
    }
}
