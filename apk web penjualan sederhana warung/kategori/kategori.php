<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kategori</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="container">

<div class="category-layout">

    <section class="panel">
        <h3>Daftar kategori</h3>
        <p class="muted">5 kategori • 3 produk dan 2 pengeluaran</p>

        <div class="search-area">
            <div>
                <label>Cari kategori</label>
                <input type="text" placeholder="Nama kategori">
            </div>

            <div>
                <label>Jenis kategori</label>
                <select>
                    <option>Semua jenis</option>
                    <option>Produk</option>
                    <option>Pengeluaran</option>
                </select>
            </div>

            <button type="button">Cari</button>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Makanan</td>
                        <td>Produk</td>
                        <td>Menu makanan utama</td>
                        <td><a href="#">Edit</a> / <a href="#">Hapus</a></td>
                    </tr>
                    <tr>
                        <td>Minuman</td>
                        <td>Produk</td>
                        <td>Minuman panas dan dingin</td>
                        <td><a href="#">Edit</a> / <a href="#">Hapus</a></td>
                    </tr>
                    <tr>
                        <td>Camilan</td>
                        <td>Produk</td>
                        <td>Makanan ringan</td>
                        <td><a href="#">Edit</a> / <a href="#">Hapus</a></td>
                    </tr>
                    <tr>
                        <td>Bahan Baku</td>
                        <td>Pengeluaran</td>
                        <td>Belanja bahan untuk memasak</td>
                        <td><a href="#">Edit</a> / <a href="#">Hapus</a></td>
                    </tr>
                    <tr>
                        <td>Operasional</td>
                        <td>Pengeluaran</td>
                        <td>Biaya kegiatan harian warung</td>
                        <td><a href="#">Edit</a> / <a href="#">Hapus</a></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p class="muted">
            Jenis Produk dipakai pada data produk.
            Jenis Pengeluaran dipakai pada pencatatan pengeluaran.
        </p>
    </section>

    <section class="panel">
        <h3>Tambah/Ubah Kategori</h3>
        <p class="muted">Mode tambah • isikan data kategori baru.</p>

        <form>
            <label>Nama kategori</label>
            <input type="text" placeholder="Masukkan nama kategori">

            <label>Jenis kategori</label>
            <select>
                <option>Pilih Produk / Pengeluaran</option>
                <option>Produk</option>
                <option>Pengeluaran</option>
            </select>

            <label>Keterangan</label>
            <textarea placeholder="Tuliskan keterangan kategori"></textarea>

            <button type="button">Simpan</button>
            <button type="reset">Batal</button>
        </form>

        <p class="muted">
            Pilih Edit pada daftar untuk mengubah kategori melalui formulir ini.
        </p>
    </section>

</div>
</main>
</body>
</html>
