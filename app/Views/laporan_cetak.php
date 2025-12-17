<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan</title>
    <style>
        body { font-family: Arial; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid black;
            padding: 8px;
        }
        th { background-color: #eee; }
    </style>
</head>

<body onload="window.print()">

<h2 style="text-align:center">
    LAPORAN 
    
</h2>

<?php if (!empty($_GET['start_date'])): ?>
<p><b>Periode:</b> <?= $_GET['start_date'] ?> s/d <?= $_GET['end_date'] ?></p>
<?php endif; ?>

<table>
    <tr>
        <th>No</th>
        <th>Nama Klien</th>
        <th>Paket</th>
        <th>Tanggal Booking</th>
        <th>Tanggal Selesai</th>
        <th>Pendapatan</th>
    </tr>

    <?php 
    $no = 1; 
    foreach ($data as $d): ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['nama_klien']; ?></td>
    <td><?= $d['nama_paket']; ?></td>
    <td><?= $d['tanggal_booking']; ?></td>
    <td><?= $d['tanggal_selesai']; ?></td>
    <td>Rp <?= number_format($d['pendapatan'], 0, ',', '.'); ?></td>
</tr>
<?php endforeach; ?>
<td></td>
<td></td>
<td></td>
<td></td>
<td>Total Pendapatan</td>
<td>Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></td>

</table>

</body>
</html>
