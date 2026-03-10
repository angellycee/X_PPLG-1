<?php include 'sistim.php';?>
<html>
    <head>
        <title>Kalkulator Segitiga</title>
    </head>
    <body>
        <h1>Alas = <?= cek_data("alas"); ?></h1>
        <h1>Tinggi = <?= cek_data("tinggi"); ?></h1>
        <h1>Luas = <?= luas_segitiga("tiga");?></h1>
        <hr>
        <form action="" method="get">
            <label>Alas</label>
            <input type="number" name="alas">
            <label>Tinggi</label>
            <input type="number" name="tinggi">
            <hr>

            <input type="submit" value="jumlahkan">
        </form>
    </body>
</html>