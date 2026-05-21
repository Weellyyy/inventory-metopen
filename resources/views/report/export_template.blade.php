<!DOCTYPE html>
<html>
<head>
    <title>Laporan Inventory</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; padding: 0; font-size: 18px; }
        .header p { margin: 5px 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background-color: #f4f4f4; font-weight: bold; }
        .text-left { text-align: left; }
        .total-row { font-weight: bold; background-color: #f9f9f9; }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Rekap Stok Barang</h2>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-left">Kode</th>
                <th class="text-left">Nama Barang</th>
                <th>Kategori</th>
                <th>Stok Awal</th>
                <th>Masuk</th>
                <th>Keluar</th>
                <th>Stok Akhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            <tr>
                <td class="text-left">{{ $item->kode_barang }}</td>
                <td class="text-left">{{ $item->nama_barang }}</td>
                <td>{{ $item->kategori }}</td>
                <td>{{ $item->stok_awal }}</td>
                <td style="color: green;">+{{ $item->masuk_periode }}</td>
                <td style="color: red;">-{{ $item->keluar_periode }}</td>
                <td><strong>{{ $item->stok_akhir }}</strong></td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="3" class="text-left">TOTAL</td>
                <td>{{ $totals['stok_awal'] }}</td>
                <td style="color: green;">+{{ $totals['masuk'] }}</td>
                <td style="color: red;">-{{ $totals['keluar'] }}</td>
                <td>{{ $totals['stok_akhir'] }}</td>
            </tr>
        </tfoot>
    </table>

</body>
</html>