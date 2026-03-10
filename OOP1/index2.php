<?php include 'proses.php'; ?>
<html>
    <head>
        <title>OOP sederhana</title>
    </head>
    <body>  
        <h1><?= $cek->tampil_nama("nama"); ?></h1>
        <h1><?= $cek->tampil_umur("umur"); ?></h1>
        <h1><?= $cek->tampil_jk("jk"); ?></h1>
        <hr>
        <form action="" method = "get">
            <label>Masukkan nama</label>
            <input type="text" name="nama">
            <label>Masukkan umur</label>
            <input type="number" name="umur">
            <label>Masukkan jenis kelamin</label>
            <input type="text" name="jk">
            <input type="submit" value = "KIRIM">
        </form>    
        <a href="index2.php">
            <button>Bersihkannn</button>
        </a>
    </body>
</html>