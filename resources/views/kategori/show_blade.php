<!DOCTYPE html>
<html>
<head>
    <title>Detail Kategori</title>
</head>
<body>

<h1>Detail Kategori</h1>

<p>ID: {{ $kategori['id'] }}</p>
<p>Nama: {{ $kategori['nama'] }}</p>
<p>Deskripsi: {{ $kategori['deskripsi'] }}</p>
<p>Jumlah Buku: {{ $kategori['jumlah_buku'] }}</p>

<a href="/kategori">Kembali</a>

</body>
</html>