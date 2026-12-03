<?php
/**
 * Pembuat PDF tabel sederhana (tanpa library). Font Helvetica bawaan PDF.
 */
class SimplePdfTable
{
    private const PW = 841.89;   // A4 landscape
    private const PH = 595.28;
    private const M = 30.0;
    private const FS = 7.5;      // ukuran font isi
    private const LH = 9.5;      // tinggi baris teks
    private const PAD = 3.5;

    private const W = [
        32=>278,33=>278,34=>355,35=>556,36=>556,37=>889,38=>667,39=>191,40=>333,41=>333,42=>389,43=>584,
        44=>278,45=>333,46=>278,47=>278,48=>556,49=>556,50=>556,51=>556,52=>556,53=>556,54=>556,55=>556,
        56=>556,57=>556,58=>278,59=>278,60=>584,61=>584,62=>584,63=>556,64=>1015,65=>667,66=>667,67=>722,
        68=>722,69=>667,70=>611,71=>778,72=>722,73=>278,74=>500,75=>667,76=>556,77=>833,78=>722,79=>778,
        80=>667,81=>778,82=>722,83=>667,84=>611,85=>722,86=>667,87=>944,88=>667,89=>667,90=>611,91=>278,
        92=>278,93=>278,94=>469,95=>556,96=>333,97=>556,98=>556,99=>500,100=>556,101=>556,102=>278,
        103=>556,104=>556,105=>222,106=>222,107=>500,108=>222,109=>833,110=>556,111=>556,112=>556,
        113=>556,114=>333,115=>500,116=>278,117=>556,118=>500,119=>722,120=>500,121=>500,122=>500,
        123=>334,124=>260,125=>334,126=>584,
    ];

    private array $pages = [];
    private string $cur = '';
    private float $y = 0;
    private array $colW = [];
    private array $columns = [];

    private function enc(string $s): string
    {
        $s = str_replace(["\r\n", "\r", "\t"], ["\n", "\n", ' '], $s);
        $out = false;
        if (function_exists('iconv')) {
            $out = @iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', $s);
        }
        if ($out === false || $out === null) {
            $out = function_exists('mb_convert_encoding')
                ? @mb_convert_encoding($s, 'ISO-8859-1', 'UTF-8')
                : $s;
        }
        return preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string) $out);
    }

    private function cw(string $s, float $size, bool $bold = false): float
    {
        $w = 0;
        $n = strlen($s);
        for ($i = 0; $i < $n; $i++) {
            $c = ord($s[$i]);
            $w += self::W[$c] ?? 556;
        }
        return $w * $size / 1000 * ($bold ? 1.06 : 1);
    }

    private function esc(string $s): string
    {
        $r = '';
        $n = strlen($s);
        for ($i = 0; $i < $n; $i++) {
            $c = ord($s[$i]);
            if ($c === 40 || $c === 41 || $c === 92) {
                $r .= '\\' . $s[$i];
            } elseif ($c < 32 || $c > 126) {
                $r .= sprintf('\\%03o', $c);
            } else {
                $r .= $s[$i];
            }
        }
        return $r;
    }

    /** Pecah teks (sudah ter-encode) menjadi baris sesuai lebar. */
    private function wrap(string $text, float $width, float $size, bool $bold, int $maxLines): array
    {
        $lines = [];
        foreach (explode("\n", $text) as $para) {
            $words = preg_split('/ +/', trim($para));
            $line = '';
            foreach ($words as $word) {
                if ($word === '') {
                    continue;
                }
                $try = $line === '' ? $word : $line . ' ' . $word;
                if ($this->cw($try, $size, $bold) <= $width) {
                    $line = $try;
                    continue;
                }
                if ($line !== '') {
                    $lines[] = $line;
                    $line = '';
                }
                // kata terlalu panjang: potong per karakter
                while ($this->cw($word, $size, $bold) > $width && strlen($word) > 1) {
                    $cut = strlen($word);
                    while ($cut > 1 && $this->cw(substr($word, 0, $cut), $size, $bold) > $width) {
                        $cut--;
                    }
                    $lines[] = substr($word, 0, $cut);
                    $word = substr($word, $cut);
                }
                $line = $word;
            }
            $lines[] = $line;
        }
        if (count($lines) > $maxLines) {
            $lines = array_slice($lines, 0, $maxLines);
            $last = rtrim($lines[$maxLines - 1]);
            while ($last !== '' && $this->cw($last . '...', $size, $bold) > $width) {
                $last = substr($last, 0, -1);
            }
            $lines[$maxLines - 1] = $last . '...';
        }
        return $lines ?: [''];
    }

    private function text(float $x, float $y, string $s, float $size, bool $bold = false, array $rgb = [0.15, 0.2, 0.27]): void
    {
        $this->cur .= sprintf(
            "BT %.3f %.3f %.3f rg /%s %.2f Tf %.2f %.2f Td (%s) Tj ET\n",
            $rgb[0], $rgb[1], $rgb[2], $bold ? 'F2' : 'F1', $size, $x, self::PH - $y, $this->esc($s)
        );
    }

    private function rect(float $x, float $y, float $w, float $h, ?array $fill = null, ?array $stroke = null): void
    {
        $op = '';
        if ($fill) {
            $this->cur .= sprintf("%.3f %.3f %.3f rg\n", $fill[0], $fill[1], $fill[2]);
            $op = 'f';
        }
        if ($stroke) {
            $this->cur .= sprintf("%.3f %.3f %.3f RG 0.4 w\n", $stroke[0], $stroke[1], $stroke[2]);
            $op = $fill ? 'B' : 'S';
        }
        $this->cur .= sprintf("%.2f %.2f %.2f %.2f re %s\n", $x, self::PH - $y - $h, $w, $h, $op);
    }

    private function newPage(bool $withHeader = true): void
    {
        if ($this->cur !== '') {
            $this->pages[] = $this->cur;
        }
        $this->cur = '';
        $this->y = self::M;
        if ($withHeader && $this->columns) {
            $this->headerRow();
        }
    }

    private function headerRow(): void
    {
        $lines = [];
        $max = 1;
        foreach ($this->columns as $i => $c) {
            $lines[$i] = $this->wrap($this->enc($c), $this->colW[$i] - 2 * self::PAD, self::FS, true, 3);
            $max = max($max, count($lines[$i]));
        }
        $h = $max * self::LH + 2 * self::PAD;
        $x = self::M;
        foreach ($this->columns as $i => $c) {
            $this->rect($x, $this->y, $this->colW[$i], $h, [0.114, 0.306, 0.847], [0.114, 0.306, 0.847]);
            foreach ($lines[$i] as $k => $ln) {
                $this->text($x + self::PAD, $this->y + self::PAD + self::FS + $k * self::LH - 1, $ln, self::FS, true, [1, 1, 1]);
            }
            $x += $this->colW[$i];
        }
        $this->y += $h;
    }

    /**
     * @param string[] $columns
     * @param array<int,string[]> $rows
     */
    public function build(string $company, string $system, string $title, array $columns, array $rows): string
    {
        $this->columns = $columns;
        $usable = self::PW - 2 * self::M;

        // Lebar kolom proporsional terhadap isi (dibatasi).
        $want = [];
        foreach ($columns as $i => $c) {
            $len = strlen($this->enc($c));
            $sample = 0;
            foreach (array_slice($rows, 0, 200) as $r) {
                $sample = max($sample, min(60, strlen($this->enc($r[$i] ?? ''))));
            }
            $want[$i] = max(6, min(60, max($len * 0.8, $sample)));
        }
        $sum = array_sum($want) ?: 1;
        foreach ($want as $i => $w) {
            $this->colW[$i] = max(34, $usable * $w / $sum);
        }
        $scale = $usable / array_sum($this->colW);
        foreach ($this->colW as $i => $w) {
            $this->colW[$i] = $w * $scale;
        }

        $this->cur = '';
        $this->y = self::M;

        // Kop laporan.
        $cx = static fn(float $w, float $size, string $s, self $o, bool $b): float =>
            self::M + ($usable - $o->cw($s, $size, $b)) / 2;

        $c1 = $this->enc($company);
        $this->text($cx(0, 16, $c1, $this, true), $this->y + 16, $c1, 16, true, [0.114, 0.306, 0.847]);
        $this->y += 22;
        $c2 = $this->enc($system);
        $this->text($cx(0, 9, $c2, $this, false), $this->y + 9, $c2, 9, false, [0.39, 0.45, 0.55]);
        $this->y += 12;
        $this->cur .= sprintf("0.114 0.306 0.847 RG 1.2 w %.2f %.2f m %.2f %.2f l S\n",
            self::M, self::PH - $this->y - 3, self::PW - self::M, self::PH - $this->y - 3);
        $this->y += 14;
        $c3 = $this->enc($title);
        $this->text($cx(0, 12, $c3, $this, true), $this->y + 12, $c3, 12, true);
        $this->y += 20;
        $this->text(self::M, $this->y + 8, 'Tanggal Cetak: ' . date('d-m-Y H:i:s'), 8);
        $this->y += 11;
        $this->text(self::M, $this->y + 8, 'Jumlah Data: ' . count($rows), 8);
        $this->y += 16;

        $this->headerRow();

        if (!$rows) {
            $this->rect(self::M, $this->y, $usable, 24, null, [0.86, 0.89, 0.92]);
            $msg = 'Belum ada data.';
            $this->text($cx(0, 9, $msg, $this, false), $this->y + 15, $msg, 9);
            $this->y += 24;
        }

        $limit = self::PH - self::M - 14;
        foreach ($rows as $n => $row) {
            $cells = [];
            $max = 1;
            foreach ($columns as $i => $_) {
                $cells[$i] = $this->wrap($this->enc((string) ($row[$i] ?? '')), $this->colW[$i] - 2 * self::PAD, self::FS, false, 8);
                $max = max($max, count($cells[$i]));
            }
            $h = $max * self::LH + 2 * self::PAD;
            if ($this->y + $h > $limit) {
                $this->newPage();
            }
            $x = self::M;
            $fill = ($n % 2 === 1) ? [0.945, 0.961, 0.976] : [1, 1, 1];
            foreach ($columns as $i => $_) {
                $this->rect($x, $this->y, $this->colW[$i], $h, $fill, [0.86, 0.89, 0.92]);
                foreach ($cells[$i] as $k => $ln) {
                    $this->text($x + self::PAD, $this->y + self::PAD + self::FS + $k * self::LH - 1, $ln, self::FS);
                }
                $x += $this->colW[$i];
            }
            $this->y += $h;
        }

        $this->pages[] = $this->cur;
        return $this->assemble();
    }

    private function assemble(): string
    {
        $total = count($this->pages);
        $objs = [];
        $objs[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $kids = [];
        for ($i = 0; $i < $total; $i++) {
            $kids[] = (5 + $i * 2) . ' 0 R';
        }
        $objs[2] = '<< /Type /Pages /Kids [' . implode(' ', $kids) . '] /Count ' . $total . ' >>';
        $objs[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objs[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

        foreach ($this->pages as $i => $content) {
            $footer = sprintf(
                "BT 0.39 0.45 0.55 rg /F1 7 Tf %.2f %.2f Td (%s) Tj ET\n",
                self::M, 16, $this->esc('Dokumen dibuat otomatis oleh sistem SIKBD.')
            );
            $footer .= sprintf(
                "BT 0.39 0.45 0.55 rg /F1 7 Tf %.2f %.2f Td (%s) Tj ET\n",
                self::PW - self::M - 70, 16, $this->esc('Halaman ' . ($i + 1) . ' dari ' . $total)
            );
            $stream = $content . $footer;
            $pageNo = 5 + $i * 2;
            $objs[$pageNo] = sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2f %.2f] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>',
                self::PW, self::PH, $pageNo + 1
            );
            $objs[$pageNo + 1] = '<< /Length ' . strlen($stream) . " >>\nstream\n" . $stream . 'endstream';
        }

        ksort($objs);
        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [];
        foreach ($objs as $num => $body) {
            $offsets[$num] = strlen($pdf);
            $pdf .= $num . " 0 obj\n" . $body . "\nendobj\n";
        }
        $xref = strlen($pdf);
        $count = max(array_keys($objs)) + 1;
        $pdf .= "xref\n0 $count\n0000000000 65535 f \n";
        for ($n = 1; $n < $count; $n++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$n]);
        }
        $pdf .= "trailer\n<< /Size $count /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";
        return $pdf;
    }
}
