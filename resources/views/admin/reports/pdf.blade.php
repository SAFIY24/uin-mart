
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>{{ $reportTitle }}</title>

    <style>
        @page {
            margin: 35px;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #292929;
            line-height: 1.6;
        }

        .header {
            border-bottom: 3px solid #800e19;
            padding-bottom: 16px;
            margin-bottom: 23px;
        }

        .brand {
            font-size: 26px;
            font-weight: bold;
            color: #800e19;
            margin: 0;
        }

        .university {
            font-size: 11px;
            color: #666;
        }

        .report-title {
            text-align: center;
            font-size: 19px;
            text-transform: uppercase;
            color: #800e19;
            margin-bottom: 8px;
        }

        .report-meta {
            text-align: center;
            color: #666;
            font-size: 10px;
            margin-bottom: 23px;
        }

        .sandbox {
            background: #fff4d8;
            border: 1px solid #ead6a0;
            color: #956600;
            padding: 12px;
            margin-bottom: 22px;
        }

        .summary {
            background: #800e19;
            color: white;
            padding: 20px;
            margin-bottom: 22px;
        }

        .summary strong {
            display: block;
            font-size: 25px;
            margin-top: 5px;
        }

        h2 {
            color: #800e19;
            font-size: 15px;
            margin-top: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th {
            background: #800e19;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 10px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #e7dfe1;
        }

        tbody tr:nth-child(even) {
            background: #faf5f6;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }

        .number {
            text-align: right;
            white-space: nowrap;
        }

        .note {
            padding: 12px;
            background: #f4f4f4;
            font-size: 10px;
            color: #666;
            margin-top: 15px;
        }

        .signature {
            width: 200px;
            margin-left: auto;
            text-align: center;
            margin-top: 30px;
            page-break-inside: avoid;
        }

        .footer {
            margin-top: 30px;
            padding-top: 12px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #888;
            font-size: 9px;
        }

        .wallet-table td,
        .wallet-table th {
            font-size: 9px;
            padding: 8px;
        }

        .chart-track {
            background: #f5e7e9;
            height: 12px;
        }

        .chart-fill {
            background: #800e19;
            height: 12px;
        }
    </style>
</head>

<body>

    <header class="header">
        <div class="brand">UIN MART</div>

        <div class="university">
            Universitas Islam Negeri Imam Bonjol Padang
            <br>
            Sistem Marketplace Mahasiswa
        </div>
    </header>

    <h1 class="report-title">
        {{ $reportTitle }}
    </h1>

    <div class="report-meta">
        Periode: {{ $period }}
        <br>
        Dicetak: {{ $printedAt }}
    </div>

    @if($isSandbox)

        <div class="sandbox">
            <strong>MODE SANDBOX</strong>
            <br>
            Laporan ini berisi data simulasi pengujian.
            Bukan bukti pencairan dana atau saldo rekening bank.
        </div>

    @endif

    @if(!empty($rows))

        <div class="summary">

            {{ $rows[0][0] }}

            <strong>
                @if($rows[0][2] === 'Rp')
                    Rp {{ number_format($rows[0][1], 0, ',', '.') }}
                @else
                    {{ number_format($rows[0][1], 0, ',', '.') }}
                    {{ $rows[0][2] }}
                @endif
            </strong>

        </div>

    @endif

    <h2>Rincian Laporan</h2>

    <table>
        <thead>
            <tr>
                <th width="8%">No.</th>
                <th>Keterangan</th>
                <th class="number">Jumlah</th>
            </tr>
        </thead>

        <tbody>

            @foreach($rows as $index => $row)

                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>{{ $row[0] }}</td>

                    <td class="number">

                        @if($row[2] === 'Rp')

                            Rp {{ number_format($row[1], 0, ',', '.') }}

                        @else

                            {{ number_format($row[1], 0, ',', '.') }}
                            {{ $row[2] }}

                        @endif

                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>

    @if($tab === 'all')

        <h2>Grafik Pesanan Bulanan</h2>

        @php
            $monthlyMap = $monthlyOrders->keyBy(
                fn ($item) => $item->tahun . '-' .
                    str_pad($item->bulan, 2, '0', STR_PAD_LEFT)
            );

            $maxOrders = max(
                1,
                (int) $monthlyOrders->max('jumlah')
            );
        @endphp

        <table>

            @foreach(range(11, 0) as $offset)

                @php
                    $date = now()->startOfMonth()->subMonths($offset);

                    $value = (int) (
                        $monthlyMap->get(
                            $date->format('Y-m')
                        )?->jumlah ?? 0
                    );

                    $percentage = ($value / $maxOrders) * 100;
                @endphp

                <tr>
                    <td width="20%">
                        {{ $date->format('M Y') }}
                    </td>

                    <td width="65%">
                        <div class="chart-track">
                            <div
                                class="chart-fill"
                                style="width:{{ $percentage }}%;"
                            ></div>
                        </div>
                    </td>

                    <td class="number">
                        {{ $value }}
                    </td>
                </tr>

            @endforeach

        </table>

        <div class="note">
            Grafik menampilkan seluruh pesanan selama
            12 bulan terakhir dan tidak mengikuti filter tanggal.
        </div>

    @endif

    @if($tab === 'seller')

        <h2>Daftar Keuangan Seller</h2>

        <table class="wallet-table">

            <thead>
                <tr>
                    <th>Seller</th>
                    <th>Saldo Tersedia</th>
                    <th>Ditahan</th>
                    <th>Penarikan</th>
                    <th>Pendapatan</th>
                    <th>Dicairkan</th>
                </tr>
            </thead>

            <tbody>

                @forelse($wallets as $wallet)

                    <tr>

                        <td>
                            {{ $wallet->seller_name
                                ?: 'Seller #' . $wallet->seller_id }}
                            <br>
                            ID: {{ $wallet->seller_id }}
                        </td>

                        <td class="number">
                            Rp {{ number_format(
                                $wallet->available_balance, 0, ',', '.'
                            ) }}
                        </td>

                        <td class="number">
                            Rp {{ number_format(
                                $wallet->held_balance, 0, ',', '.'
                            ) }}
                        </td>

                        <td class="number">
                            Rp {{ number_format(
                                $wallet->withdrawal_balance, 0, ',', '.'
                            ) }}
                        </td>

                        <td class="number">
                            Rp {{ number_format(
                                $wallet->total_income, 0, ',', '.'
                            ) }}
                        </td>

                        <td class="number">
                            Rp {{ number_format(
                                $wallet->total_withdrawn, 0, ',', '.'
                            ) }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6">
                            Belum ada wallet Seller.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

        <div class="note">
            Saldo wallet merupakan saldo pada saat laporan dibuat.
            Filter tanggal hanya berlaku untuk pembayaran penjualan.
            Pembayaran COD langsung tidak termasuk saldo wallet.
        </div>

    @endif

    <div class="note">
        <strong>Catatan:</strong>
        Nominal pembayaran merupakan nilai bruto yang tercatat
        dalam sistem, bukan laba bersih atau saldo rekening bank.
    </div>

    <div class="signature">
        Administrator UIN Mart

        <div style="height:55px;"></div>

        <strong>________________________</strong>
    </div>

    <div class="footer">
        Dokumen dihasilkan secara otomatis oleh sistem UIN Mart.
        <br>
        {{ $printedAt }}
    </div>

</body>
</html>
