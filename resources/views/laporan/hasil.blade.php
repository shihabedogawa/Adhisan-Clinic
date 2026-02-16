<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hasil Pemeriksaan Laboratorium</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #000; padding: 6px; }
        .no-border td { border: none; }
    </style>
</head>
<body>

<h2>HASIL PEMERIKSAAN LABORATORIUM</h2>

<table class="no-border">
    <tr>
        <td>Pasien</td>
        <td>: {{ $hasil->orderDetail->order->kunjungan->pasien->nama }}</td>
    </tr>
    <tr>
        <td>Tanggal Pemeriksaan</td>
        <td>: {{ $hasil->waktu_pemeriksaan->format('d-m-Y H:i') }}</td>
    </tr>
    <tr>
        <td>Analis</td>
        <td>: {{ $hasil->analis->name }}</td>
    </tr>
    <tr>
        <td>Dokter Validasi</td>
        <td>: {{ $hasil->dokter->name }}</td>
    </tr>
</table>

<table>
    <thead>
        <tr>
            <th>Pemeriksaan</th>
            <th>Hasil</th>
            <th>Interpretasi</th>
            <th>Nilai Rujukan</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>{{ $hasil->orderDetail->pemeriksaan->nama }}</td>
            <td>{{ $hasil->nilai_hasil }}</td>
            <td>{{ ucfirst($hasil->interpretasi) }}</td>
            <td>{{ $hasil->orderDetail->pemeriksaan->nilai_rujukan }}</td>
        </tr>
    </tbody>
</table>

<br><br>

<table class="no-border">
    <tr>
        <td width="60%"></td>
        <td>
            <strong>Dokter Penanggung Jawab</strong><br><br><br>
            {{ $hasil->dokter->name }}
        </td>
    </tr>
</table>

</body>
</html>
