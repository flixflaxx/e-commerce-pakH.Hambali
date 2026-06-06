<?php

namespace App\controllers\admin;

use App\core\Auth;
use App\models\Order;

class ReportController {
    private Order $order;

    public function __construct() {
        $this->order = new Order();
    }

    public function index(): void {
        Auth::requireAdmin();
        $from = $_GET['from'] ?? date('Y-m-01');
        $to   = $_GET['to']   ?? date('Y-m-d');
        $type = $_GET['type'] ?? 'revenue';

        $reportRevenue = $this->order->reportRevenue($from, $to);
        $reportOrders  = $this->order->reportOrders($from, $to);
        $reportSales   = $this->order->reportSales($from, $to);

        $totalRevenue = array_sum(array_column($reportRevenue, 'pendapatan'));
        $totalOrders  = count($reportOrders);
        $totalSoldQty = array_sum(array_column($reportSales, 'total_terjual'));

        require __DIR__ . '/../../views/admin/reports/index.php';
    }

    public function export(): void {
        Auth::requireAdmin();

        // Matikan output buffering XAMPP
        ini_set('output_buffering', 'Off');
        ini_set('zlib.output_compression', 'Off');

        $from = $_GET['from'] ?? date('Y-m-01');
        $to   = $_GET['to']   ?? date('Y-m-d');
        $type = $_GET['type'] ?? 'revenue';

        // Bersihkan semua output buffer
        while (ob_get_level() > 0) ob_end_clean();

        switch ($type) {
            case 'orders': $this->exportOrders($from, $to); break;
            case 'sales':  $this->exportSales($from, $to);  break;
            default:       $this->exportRevenue($from, $to);
        }
    }

    private function exportRevenue(string $from, string $to): void {
        $data     = $this->order->reportRevenue($from, $to);
        $title    = 'Laporan Pendapatan';
        $filename = "laporan-pendapatan_{$from}_sd_{$to}";
        $headers  = [
            'No', 'Tanggal', 'Item Order', 'Jumlah Item Order',
            'Pendapatan (Rp)', 'Pending (Rp)', 'Gagal (Rp)', 'Total (Rp)'
        ];

        $rows = [];
        $no   = 1;
        $sumOrder = $sumItem = $sumPend = $sumPending = $sumGagal = $sumTotal = 0;

        foreach ($data as $r) {
            $jumlahItem = (int)($r['jumlah_item'] ?? 0);
            $totalSemua = (float)($r['total_semua'] ?? ($r['pendapatan'] + $r['pending'] + $r['gagal']));
            $rows[] = [
                $no++,
                date('d/m/Y', strtotime($r['tanggal'])),
                $r['jumlah_order'],
                $jumlahItem,
                number_format($r['pendapatan'], 0, ',', '.'),
                number_format($r['pending'],    0, ',', '.'),
                number_format($r['gagal'],      0, ',', '.'),
                number_format($totalSemua,      0, ',', '.'),
            ];
            $sumOrder   += $r['jumlah_order'];
            $sumItem    += $jumlahItem;
            $sumPend    += $r['pendapatan'];
            $sumPending += $r['pending'];
            $sumGagal   += $r['gagal'];
            $sumTotal   += $totalSemua;
        }

        $rows[] = [
            'TOTAL', '', $sumOrder, $sumItem,
            number_format($sumPend,    0, ',', '.'),
            number_format($sumPending, 0, ',', '.'),
            number_format($sumGagal,   0, ',', '.'),
            number_format($sumTotal,   0, ',', '.'),
        ];

        $this->sendExcel($filename, $title, $from, $to, $headers, $rows);
    }

    private function exportOrders(string $from, string $to): void {
        $data     = $this->order->reportOrders($from, $to);
        $title    = 'Laporan Pemesanan';
        $filename = "laporan-pemesanan_{$from}_sd_{$to}";
        $headers  = ['No', 'Kode Order', 'Nama Customer', 'Email', 'Nama Penerima', 'No. HP', 'Alamat', 'Metode Bayar', 'Total (Rp)', 'Status', 'Tanggal'];

        $statusLabel = ['pending'=>'Menunggu','paid'=>'Dibayar','shipped'=>'Dikirim','failed'=>'Gagal','done'=>'Selesai'];
        $methodLabel = ['cod'=>'Cash On Delivery (COD)','transfer'=>'Virtual Account'];

        $rows = [];
        $no   = 1;
        foreach ($data as $r) {
            $rows[] = [
                $no++,
                $r['order_code'],
                $r['nama_customer'],
                $r['email'],
                $r['nama_penerima'],
                $r['no_hp'],
                $r['alamat'],
                $methodLabel[$r['metode_bayar']] ?? $r['metode_bayar'],
                number_format($r['total'], 0, ',', '.'),
                $statusLabel[$r['status']] ?? $r['status'],
                date('d/m/Y H:i', strtotime($r['tanggal'])),
            ];
        }

        $this->sendExcel($filename, $title, $from, $to, $headers, $rows);
    }

    private function exportSales(string $from, string $to): void {
        $data     = $this->order->reportSales($from, $to);
        $title    = 'Laporan Penjualan Produk';
        $filename = "laporan-penjualan_{$from}_sd_{$to}";
        $headers  = ['No', 'Nama Produk', 'Total Terjual (pcs)', 'Jumlah Order', 'Harga Rata-rata (Rp)', 'Total Pendapatan (Rp)'];

        $rows = [];
        $no   = 1;
        $sumQty = $sumOrder = $sumRevenue = 0;
        foreach ($data as $r) {
            $rows[] = [
                $no++,
                $r['nama_produk'],
                $r['total_terjual'],
                $r['jumlah_order'],
                number_format($r['harga_rata_rata'],  0, ',', '.'),
                number_format($r['total_pendapatan'], 0, ',', '.'),
            ];
            $sumQty     += $r['total_terjual'];
            $sumOrder   += $r['jumlah_order'];
            $sumRevenue += $r['total_pendapatan'];
        }
        $rows[] = ['TOTAL', '', $sumQty, $sumOrder, '', number_format($sumRevenue, 0, ',', '.')];

        $this->sendExcel($filename, $title, $from, $to, $headers, $rows);
    }

    private function sendExcel(string $filename, string $title, string $from, string $to, array $headers, array $rows): void {
        $period    = date('d/m/Y', strtotime($from)) . ' s/d ' . date('d/m/Y', strtotime($to));
        $generated = date('d/m/Y H:i');
        $cols      = count($headers);

        // Bersihkan buffer
        while (ob_get_level() > 0) ob_end_clean();

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $filename . '.xls"');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');

        $x = fn(string $v): string => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $cell = function(string $val, string $style) use ($x): string {
            $clean = str_replace(['.', ' '], '', $val);
            if (is_numeric($clean) && $clean !== '') {
                return "<Cell ss:StyleID=\"{$style}\"><Data ss:Type=\"Number\">{$clean}</Data></Cell>";
            }
            return "<Cell ss:StyleID=\"{$style}\"><Data ss:Type=\"String\">{$x($val)}</Data></Cell>";
        };

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<?mso-application progid="Excel.Sheet"?>' . "\n";
        echo '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:x="urn:schemas-microsoft-com:office:excel">' . "\n";

        echo '<Styles>
 <Style ss:ID="s_title"><Font ss:Bold="1" ss:Size="13" ss:Color="#1E3A5F" ss:FontName="Calibri"/>
  <Interior ss:Color="#DBEAFE" ss:Pattern="Solid"/>
  <Alignment ss:Horizontal="Left" ss:Vertical="Center"/></Style>
 <Style ss:ID="s_sub"><Font ss:Size="10" ss:Color="#475569" ss:FontName="Calibri"/>
  <Interior ss:Color="#F1F5F9" ss:Pattern="Solid"/>
  <Alignment ss:Horizontal="Left" ss:Vertical="Center"/></Style>
 <Style ss:ID="s_head"><Font ss:Bold="1" ss:Size="10" ss:Color="#FFFFFF" ss:FontName="Calibri"/>
  <Interior ss:Color="#1E40AF" ss:Pattern="Solid"/>
  <Alignment ss:Horizontal="Center" ss:Vertical="Center" ss:WrapText="1"/>
  <Borders>
   <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#1E3A8A"/>
   <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#1E3A8A"/>
   <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#1E3A8A"/>
   <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#1E3A8A"/>
  </Borders></Style>
 <Style ss:ID="s_data"><Font ss:Size="10" ss:FontName="Calibri"/>
  <Alignment ss:Vertical="Center"/>
  <Borders>
   <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/>
   <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/>
   <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/>
   <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/>
  </Borders></Style>
 <Style ss:ID="s_alt"><Font ss:Size="10" ss:FontName="Calibri"/>
  <Interior ss:Color="#F8FAFC" ss:Pattern="Solid"/>
  <Alignment ss:Vertical="Center"/>
  <Borders>
   <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/>
   <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/>
   <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/>
   <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/>
  </Borders></Style>
 <Style ss:ID="s_total"><Font ss:Bold="1" ss:Size="10" ss:Color="#FFFFFF" ss:FontName="Calibri"/>
  <Interior ss:Color="#1E3A5F" ss:Pattern="Solid"/>
  <Alignment ss:Vertical="Center"/>
  <Borders>
   <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="2" ss:Color="#0F172A"/>
   <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="2" ss:Color="#0F172A"/>
   <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#1E3A8A"/>
   <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#1E3A8A"/>
  </Borders></Style>
 <Style ss:ID="s_foot"><Font ss:Italic="1" ss:Size="9" ss:Color="#94A3B8" ss:FontName="Calibri"/></Style>
</Styles>' . "\n";

        echo '<Worksheet ss:Name="' . $x($title) . '">' . "\n";
        echo '<Table ss:DefaultRowHeight="18" ss:DefaultColumnWidth="100">' . "\n";
        echo '<Column ss:Width="30"/><Column ss:Width="160"/>';
        for ($i = 2; $i < $cols; $i++) echo '<Column ss:Width="120"/>';
        echo "\n";

        $merge = 'ss:MergeAcross="' . ($cols - 1) . '"';
        echo '<Row ss:Height="26"><Cell ' . $merge . ' ss:StyleID="s_title"><Data ss:Type="String">' . $x(APP_NAME) . '</Data></Cell></Row>' . "\n";
        echo '<Row ss:Height="22"><Cell ' . $merge . ' ss:StyleID="s_title"><Data ss:Type="String">' . $x($title) . '</Data></Cell></Row>' . "\n";
        echo '<Row ss:Height="18"><Cell ' . $merge . ' ss:StyleID="s_sub"><Data ss:Type="String">Periode: ' . $x($period) . '</Data></Cell></Row>' . "\n";
        echo '<Row ss:Height="6"><Cell ' . $merge . '><Data ss:Type="String"></Data></Cell></Row>' . "\n";

        echo '<Row ss:Height="22">';
        foreach ($headers as $h) echo '<Cell ss:StyleID="s_head"><Data ss:Type="String">' . $x($h) . '</Data></Cell>';
        echo '</Row>' . "\n";

        $lastIdx = count($rows) - 1;
        foreach ($rows as $i => $row) {
            $isTotal = ($i === $lastIdx && isset($row[0]) && (string)$row[0] === 'TOTAL');
            $style   = $isTotal ? 's_total' : ($i % 2 === 0 ? 's_data' : 's_alt');
            echo '<Row ss:Height="18">';
            foreach ($row as $val) echo $cell((string)$val, $style);
            echo '</Row>' . "\n";
        }

        echo '<Row ss:Height="6"><Cell ' . $merge . '><Data ss:Type="String"></Data></Cell></Row>' . "\n";
        echo '<Row ss:Height="16"><Cell ' . $merge . ' ss:StyleID="s_foot"><Data ss:Type="String">Digenerate: ' . $x($generated) . ' | ' . $x(APP_NAME) . '</Data></Cell></Row>' . "\n";
        echo '</Table></Worksheet></Workbook>';
        exit;
    }
}