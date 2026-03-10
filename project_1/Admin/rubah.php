<?php 
include 'proses.php';

// mengambil id
$id = $_GET['id_kontak'];

// query cari data
$query = "SELECT * FROM kontak WHERE id_kontak='$id'";

// jalankan query
$data = mysqli_query(db(), $query);

// ambil data
$data_kontak = mysqli_fetch_assoc($data);
?>

<html>
<head>
<title>Update Kontak</title>
<link rel="stylesheet" href="../a.css">
</head>

<body>
<body>

<div class="kotak">

<h1>Update Kontak</h1>

<form action="" method="post">

<input type="hidden" name="id_kontak" value="<?= $data_kontak['id_kontak']; ?>">

<div class="form-group">
<label>Nama</label>
<input type="text" name="nama" value="<?= $data_kontak['nama']; ?>">
</div>

<div class="form-group">
<label>Nomor</label>
<input type="text" name="no_wa" value="<?= $data_kontak['no_wa']; ?>">
</div>

<div class="form-group">
<label>Catatan</label>
<input type="text" name="catatan" value="<?= $data_kontak['catatan']; ?>">
</div>

<div class="form-group">
<input type="submit" name="dor" value="Update">
</div>

</form>

</div>


</body>

</html>