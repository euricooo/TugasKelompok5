<?php
require_once __DIR__ . '/../../includes/report_helper.php';

[$type, $report] = report_boot($pdo);
$data = report_fetch($pdo, $report);

$filename = $type . '_sikbd_' . date('Y-m-d_H-i-s') . '.csv';
report_start_download('text/csv; charset=UTF-8', $filename);

$output = fopen('php://output', 'w');

// BOM agar karakter Indonesia terbaca benar di Excel.
fwrite($output, "\xEF\xBB\xBF");

fputcsv($output, $data['columns']);

foreach ($data['rows'] as $row) {
    foreach ($row as $i => $value) {
        // Cegah CSV/formula injection.
        if (preg_match('/^[\s]*[=+\-@]/u', $value)) {
            $row[$i] = "'" . $value;
        }
    }
    fputcsv($output, $row);
}

fclose($output);
exit;
