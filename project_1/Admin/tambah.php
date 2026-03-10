<?php include "proses.php"; ?>

<html>
<head>
<title>Tambah Data</title>
<link rel="stylesheet" href="../a.css">
</head>

<body>

<div class="kotak">

<h1>Tambah Data</h1>

<form method="POST">

<div class="form-group">
<label>Nama</label>
<input type="text" name="nama">
</div>

<div class="form-group">
<label>Nomor</label>
<input type="text" name="no_wa">
</div>

<div class="form-group">
<label>Catatan</label>
<input type="text" name="catatan">
</div>

<div class="form-group">
<input type="submit" name="dor" value="kirim">
</div>

</form>

<a href="../Halaman_utama.php" class="kembali">Kembali</a>

</div>

</body>
</html>