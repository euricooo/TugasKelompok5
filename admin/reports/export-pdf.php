<?php
require_once __DIR__ . '/../../includes/report_helper.php';
require_once __DIR__ . '/../../includes/simple_pdf.php';

[$type, $report] = report_boot($pdo);
$data = report_fetch($pdo, $report);

$pdf = (new SimplePdfTable())->build(
    'PT ARUNIKA DIGITAL NUSANTARA',
    'Sistem Informasi Keamanan Basis Data (SIKBD)',
    $report['title'],
    $data['columns'],
    $data['rows']
);

$filename = $type . '_sikbd_' . date('Y-m-d_H-i-s') . '.pdf';
report_start_download('application/pdf', $filename, strlen($pdf));

echo $pdf;
exit;
