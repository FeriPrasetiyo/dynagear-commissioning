<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commissioning Report - PT. Dyna Gear Pandu Surabaya - {{ $report->judul_laporan }}</title>
    <style>
        /* Pengaturan Dasar Tampilan Layar */
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 0;
            padding: 20px;
            background: #f1f5f9;
        }

        .page-container {
            max-width: 1122px; /* Lebar standar A4 Landscape dalam piksel layar */
            margin: 0 auto;
            background: #ffffff;
            padding: 30px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        /* Tombol Navigasi Layar */
        .no-print {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            max-width: 1122px;
            margin-left: auto;
            margin-right: auto;
        }
        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 12px;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .btn-secondary { background: #475569; color: #fff; }
        .btn-success { background: #0d9488; color: #fff; }
        .btn:hover { opacity: 0.9; }

        /* Desain Header / Kop Laporan PT. Dyna Gear Pandu Surabaya */
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #1e3a8a;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }
        .brand-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .logo-img {
            max-height: 55px;
            max-width: 120px;
            width: auto;
            object-fit: contain;
        }
        .logo-box {
            width: 55px;
            height: 55px;
            background: #1e3a8a;
            color: #ffffff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .company-info h1 {
            font-size: 16px;
            font-weight: 800;
            color: #1e3a8a;
            margin: 0 0 2px 0;
            text-transform: uppercase;
        }
        .company-info p {
            font-size: 10.5px;
            color: #64748b;
            margin: 0;
            font-weight: 500;
        }

        .report-meta {
            text-align: right;
        }
        .report-meta h2 {
            font-size: 14px;
            font-weight: 800;
            color: #0d9488;
            margin: 0 0 2px 0;
            text-transform: uppercase;
        }
        .report-meta p {
            font-size: 10.5px;
            color: #475569;
            margin: 2px 0;
        }

        /* Kotak Ringkasan Informasi */
        .summary-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #1e3a8a;
            border-radius: 0 6px 6px 0;
            padding: 10px 15px;
            margin-bottom: 15px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            font-size: 11px;
        }
        .summary-item span {
            display: block;
            color: #64748b;
            font-size: 9.5px;
            text-transform: uppercase;
            margin-bottom: 1px;
        }
        .summary-item strong {
            color: #0f172a;
            font-size: 11.5px;
        }

        /* Tabel Data Profesional */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: center;
        }
        table.data-table th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 9px;
            letter-spacing: 0.3px;
        }
        table.data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .text-left { text-align: left !important; }
        .font-semibold { font-weight: 600; }
        .font-mono { font-family: 'Courier New', Courier, monospace; font-size: 10px; }
        .text-teal { color: #0d9488; font-weight: 700; }

        /* PENGATURAN CETAK / PRINT UKURAN A4 LANDSCAPE */
        @media print {
            .no-print { display: none !important; }
            body {
                padding: 0 !important;
                background: #fff !important;
            }
            .page-container {
                max-width: 100% !important;
                width: 100% !important;
                padding: 0 !important;
                box-shadow: none !important;
                border-radius: 0 !important;
            }
            .summary-card {
                background: #f8fafc !important;
                -webkit-print-color-adjust: exact;
            }
            table.data-table th {
                background-color: #1e3a8a !important;
                color: #fff !important;
                -webkit-print-color-adjust: exact;
            }
            @page {
                size: A4 landscape;
                margin: 10mm;
            }
        }
    </style>
</head>
<body onload="window.print()">

    @php
        $logoUrl = file_exists(public_path('images/logo-dynagear.png'))
            ? asset('images/logo-dynagear.png')
            : null;
    @endphp

    <!-- Tombol Navigasi (Hilang Saat Diprint) -->
    <div class="no-print">
        <button onclick="window.history.back()" class="btn btn-secondary">← Kembali</button>
        <button onclick="window.print()" class="btn btn-success">🖨️ Cetak / Print A4</button>
    </div>

    <div class="page-container">
        <!-- KOP / HEADER LAPORAN PT. DYNA GEAR PANDU SURABAYA -->
        <div class="report-header">
            <div class="brand-section">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logo PT. Dyna Gear Pandu Surabaya" class="logo-img">
                @else
                    <div class="logo-box">
                        DGP
                    </div>
                @endif
                <div class="company-info">
                    <h1>PT. DYNAGEAR PANDU SURABAYA</h1>
                    <p>Industrial Gearbox Specialists, Commissioning & Quality Inspection</p>
                </div>
            </div>
            <div class="report-meta">
                <h2>Commissioning Report</h2>
                <p><strong>{{ $report->judul_laporan }}</strong></p>
                <p>Klien: <strong>{{ $report->company->nama_perusahaan ?? '-' }}</strong></p>
                <p>Periode: {{ $report->tanggal_mulai }} s/d {{ $report->tanggal_selesai }}</p>
            </div>
        </div>

        <!-- KOTAK RINGKASAN INFORMASI -->
        <div class="summary-card">
            <div class="summary-item">
                <span>Perusahaan Klien</span>
                <strong>{{ $report->company->nama_perusahaan ?? '-' }}</strong>
            </div>
            <div class="summary-item">
                <span>Judul Laporan</span>
                <strong>{{ $report->judul_laporan }}</strong>
            </div>
            <div class="summary-item">
                <span>Total Perangkat</span>
                <strong>{{ $report->items->count() }} Unit</strong>
            </div>
            <div class="summary-item">
                <span>Tanggal Cetak</span>
                <strong>{{ date('d M Y') }}</strong>
            </div>
        </div>

        <!-- TABEL UTAMA KOMPLIT -->
        <table class="data-table">
            <thead>
                <tr>
                    <th class="text-left" style="width: 15%;">Deskripsi</th>
                    <th class="text-left" style="width: 11%;">Type Gearbox</th>
                    <th class="text-left" style="width: 12%;">Station</th>
                    <th style="width: 9%;">Serial Number</th>
                    <th style="width: 5%;">Ratio [i]</th>
                    <th style="width: 8%;">Align Out / In</th>
                    <th style="width: 5%;">Temp [°C]</th>
                    <th style="width: 5%;">Power [kW]</th>
                    <th style="width: 9%;">Volt [RS/ST/TR]</th>
                    <th style="width: 5%;">Load [A]</th>
                    <th class="text-left" style="width: 16%;">Remarks</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($report->items as $item)
                    <tr>
                        <td class="text-left font-semibold">{{ $item->deskripsi ?? '-' }}</td>
                        <td class="text-left text-teal">{{ $item->type_gearbox ?? '-' }}</td>
                        <td class="text-left">{{ $item->station ?? '-' }}</td>
                        <td class="font-mono">{{ $item->serial_number ?? '-' }}</td>
                        <td class="font-mono">{{ $item->ratio ?? '-' }}</td>
                        <td class="font-mono">{{ $item->alignment_output ?? '-' }} / {{ $item->alignment_input ?? '-' }}</td>
                        <td class="font-mono">{{ $item->temp_c ?? '-' }}</td>
                        <td class="font-mono">{{ $item->power_kw ?? '-' }}</td>
                        <td class="font-mono">{{ $item->volt_rs ?? '-' }}/{{ $item->volt_st ?? '-' }}/{{ $item->volt_tr ?? '-' }}</td>
                        <td class="font-mono">{{ $item->current_load_a ?? '-' }}</td>
                        <td class="text-left" style="color: #475569; font-style: italic;">{{ $item->remarks ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" style="text-align: center; font-style: italic; padding: 25px; color: #64748b;">
                            Belum ada data item inspeksi pada laporan ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>