<?php include 'sistim.php';?>
<html>
    <head>
        <title>Kalkulator Lingkaran</title>
    </head>
    <body>
        <h1>Jari = <?= cek_data("sisi"); ?></h1>
        <h1>Luas = <?= luas_lingkaran("sisi");?></h1>
        <hr>
        <form action="" method="get">
            <label>Jari</label>
            <input type="number" name="sisi">
            <br>
            <input type="submit" value="jumlahkan">
        </form>
    </body>
</html>