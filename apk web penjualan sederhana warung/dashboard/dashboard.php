<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="container">

    <div class="filter-area">
        <div>
            <label>Periode</label>
            <select>
                <option>Hari ini</option>
                <option>Minggu ini</option>
                <option>Bulan ini</option>
            </select>
        </div>

        <div>
            <label>Tanggal</label>
            <input type="date" value="2026-10-20">
        </div>

        <button type="button">Tampilkan</button>
    </div>

    <section class="panel">
        <h3>Transaksi terbaru</h3>
        <p class="muted">5 transaksi tersimpan • 20 Oktober 2026</p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Tanggal / waktu</th>
                        <th>Jenis</th>
                        <th>Keterangan</th>
                        <th>Nominal</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>PG-002</td>
                        <td>20/10/2026 • 11.00</td>
                        <td>Pengeluaran</td>
                        <td>Biaya kebersihan</td>
                        <td>Rp10.000</td>
                    </tr>
                    <tr>
                        <td>PJ-003</td>
                        <td>20/10/2026 • 10.30</td>
                        <td>Penjualan</td>
                        <td>Nasi goreng, kopi, gorengan</td>
                        <td>Rp25.000</td>
                    </tr>
                    <tr>
                        <td>PJ-002</td>
                        <td>20/10/2026 • 09.10</td>
                        <td>Penjualan</td>
                        <td>Mi goreng, es teh, gorengan</td>
                        <td>Rp20.000</td>
                    </tr>
                    <tr>
                        <td>PJ-001</td>
                        <td>20/10/2026 • 08.15</td>
                        <td>Penjualan</td>
                        <td>Nasi goreng dan es teh</td>
                        <td>Rp32.000</td>
                    </tr>
                    <tr>
                        <td>PG-001</td>
                        <td>20/10/2026 • 07.30</td>
                        <td>Pengeluaran</td>
                        <td>Belanja sayur dan bumbu</td>
                        <td>Rp25.000</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p>
            <a href="transaksi.php">
                Lihat semua transaksi → Transaksi
            </a>
        </p>
    </section>

</main>
</body>
</html>
