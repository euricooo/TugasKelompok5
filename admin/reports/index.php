
<?php
require_once __DIR__ . '/../../includes/auth.php';

require_role(['admin']);
require_permission($pdo, 'reports.view');

$pageTitle = 'Laporan Sistem';
$activeMenu = 'reports';

$reports = [
    'users' => 'Laporan Data Pengguna',
    'employees' => 'Laporan Data Karyawan',
    'customers' => 'Laporan Data Pelanggan',
    'incidents' => 'Laporan Insiden Keamanan',
    'audit_logs' => 'Laporan Log Aktivitas',
    'audit_findings' => 'Laporan Temuan Audit',
    'backups' => 'Laporan Riwayat Backup'
];

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<style>
    /* Area halaman laporan */
    .reports-page .content-card {
        padding: 24px;
    }

    .reports-page .section-heading {
        margin-bottom: 22px;
    }

    .reports-page .data-table th,
    .reports-page .data-table td {
        vertical-align: middle;
    }

    /* Tombol download */
    .report-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .report-download-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-width: 112px;
        padding: 9px 12px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.2s ease;
    }

    .report-download-btn:hover {
        transform: translateY(-2px);
        text-decoration: none;
    }

    .report-download-btn .download-icon {
        font-size: 15px;
        line-height: 1;
    }

    /* CSV */
    .report-btn-csv {
        color: #475569;
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    .report-btn-csv:hover {
        color: #1e293b;
        background: #e2e8f0;
    }

    /* PDF */
    .report-btn-pdf {
        color: #dc2626;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .report-btn-pdf:hover {
        color: #b91c1c;
        background: #fee2e2;
    }

    /* Excel */
    .report-btn-excel {
        color: #15803d;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .report-btn-excel:hover {
        color: #166534;
        background: #dcfce7;
    }

    /* Tampilan tablet dan HP */
    @media (max-width: 768px) {
        .reports-page .content-card {
            padding: 16px;
        }

        .report-actions {
            min-width: 350px;
        }

        .report-download-btn {
            min-width: 100px;
        }
    }

    @media (max-width: 480px) {
        .report-actions {
            min-width: 320px;
            gap: 6px;
        }

        .report-download-btn {
            min-width: 95px;
            padding: 8px 9px;
            font-size: 11px;
        }
    }
</style>

<main class="main-content reports-page">

    <div class="page-header">
        <div>
            <h1>Laporan Sistem</h1>
            <p>Unduh laporan data SIKBD dalam berbagai format.</p>
        </div>
    </div>

    <div class="content-card">

        <div class="section-heading">
            <h2>Daftar Laporan</h2>
            <p>Pilih jenis laporan dan format file yang ingin diunduh.</p>
        </div>

        <div class="table-responsive">
            <table class="data-table">

                <thead>
                    <tr>
                        <th width="65">No.</th>
                        <th>Nama Laporan</th>
                        <th>Format Unduhan</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = 1; ?>

                    <?php foreach ($reports as $key => $name): ?>
                        <tr>
                            <td><?= $no++ ?></td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>
                                </strong>
                            </td>

                            <td>
                                <div class="report-actions">

                                    <a
                                        class="report-download-btn report-btn-csv"
                                        href="export-csv.php?type=<?= urlencode($key) ?>"
                                        title="Unduh laporan dalam format CSV"
                                    >
                                        <span class="download-icon">📄</span>
                                        <span>CSV</span>
                                    </a>

                                    <a
                                        class="report-download-btn report-btn-pdf"
                                        href="export-pdf.php?type=<?= urlencode($key) ?>"
                                        title="Unduh laporan dalam format PDF"
                                    >
                                        <span class="download-icon">📕</span>
                                        <span>PDF</span>
                                    </a>

                                    <a
                                        class="report-download-btn report-btn-excel"
                                        href="export-excel.php?type=<?= urlencode($key) ?>"
                                        title="Unduh laporan dalam format Excel"
                                    >
                                        <span class="download-icon">📗</span>
                                        <span>Excel</span>
                                    </a>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>

            </table>
        </div>

    </div>

</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
