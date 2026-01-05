<!DOCTYPE html>
<html>
<head>
    <style>
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:6px; }
    </style>
</head>
<body>
    <h3>Laporan Donasi Berhasil</h3>

    <table>
        <thead>
            <tr>
                <th>ID Pembayaran</th>
                <th>ID Donasi</th>
                <th>Metode</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr>
                <td>{{ $row->pembayaran_id }}</td>
                <td>{{ $row->id_donasi }}</td>
                <td>{{ $row->metode_pembayaran }}</td>
                <td>Rp {{ number_format($row->jumlah_pembayaran,0,',','.') }}</td>
                <td>{{ $row->tanggal_pembayaran }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
