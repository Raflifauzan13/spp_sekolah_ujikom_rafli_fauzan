<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran SPP</title>
    <style>
        /* Reset dan font */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
        }

        /* Container struk */
        .struk {
            width: 80mm;
            background: #fff;
            padding: 10px 15px;
            margin: 20px 0;
            box-shadow: 0 0 8px rgba(0,0,0,0.2);
            border-radius: 5px;
        }

        /* Header */
        .struk h2 {
            text-align: center;
            font-size: 16px;
            margin: 0 0 5px 0;
        }

        .struk h4 {
            text-align: center;
            font-size: 12px;
            margin: 0 0 15px 0;
            font-weight: normal;
        }

        /* Garis pemisah */
        .line {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }

        /* Tabel detail */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        table td {
            padding: 3px 0;
        }

        .label {
            width: 40%;
            font-weight: bold;
        }

        .value {
            width: 60%;
            text-align: right;
        }

        /* Total */
        .total {
            font-size: 14px;
            font-weight: bold;
            border-top: 1px dashed #000;
            margin-top: 5px;
            padding-top: 5px;
        }

        /* Footer */
        p {
            text-align: center;
            font-size: 12px;
            margin-top: 10px;
        }

        /* Cetak */
        @media print {
            body {
                display: block;
                background: none;
                text-align: center;
            }
            .struk {
                box-shadow: none;
                margin: 0 auto;
                page-break-after: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="struk">
        <h2>Sekolah</h2>
        <h4>Struk Pembayaran SPP</h4>

        <table>
            <tr>
                <td class="label">Nama Siswa</td>
                <td class="value">{{ $pembayaran->siswa->nama_siswa }}</td>
            </tr>
            <tr>
                <td class="label">NIS</td>
                <td class="value">{{ $pembayaran->siswa->nis }}</td>
            </tr>
            <tr>
                <td class="label">Bulan</td>
                <td class="value">{{ $pembayaran->bulan }}</td>
            </tr>
            <tr>
                <td class="label">SPP</td>
                <td class="value">Rp {{ number_format($pembayaran->spp->nominal_bulanan) }}</td>
            </tr>
            @if($pembayaran->discount)
            <tr>
                <td class="label">Diskon</td>
                <td class="value">
                    ({{ $pembayaran->discount->prestasi}}) {{ $pembayaran->discount->tipe == 'nominal' ? ($pembayaran->discount->total_discount).'%' : 'Semester penuh' }}
                </td>
            </tr>
            @endif
        </table>

        <div class="line"></div>

        <table>
            <tr class="total">
                <td class="label">Jumlah Bayar</td>
                <td class="value">Rp {{ number_format($pembayaran->jumlah_bayar) }}</td>
            </tr>
            <tr>
                <td class="label">Status</td>
                <td class="value">{{ $pembayaran->status }}</td>
            </tr>
        </table>

        <div class="line"></div>

        <p>Terima kasih atas pembayaran Anda!</p>
        <p><small>Dicetak: {{ date('d-m-Y H:i') }}</small></p>
    </div>

    <!-- Script Print Otomatis -->
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
