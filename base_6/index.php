<?php include "db.php" ; ?>
<html>
    <head>
        <title>Ambil data base dari db</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h1> Daftar Guru Kesayangan </h1>
        <a href="tambah.php'>Tambah guru</a>
        <table border=1>
            <tr>
                <th>No</th>
                <th>Nama guru</th>
                <th>Nata Pelajaran</th>
                <th>Hari</th>
            </tr>
        <?php
            // query = permintaan , kita meminta data ke db 
            $data = mysqli_query(
                $db,
                "SELECT * FROM jadwal"
            );

            //cara mengambil data sesuai kolom
            foreach ($data as $item){
                ?> 
            <tr>
                <td><?= $item['no'] ?></td>
                <td><?= $item['nama_guru'] ?></td>
                <td><?= $item['mata_pelajaran'] ?></td>
                <td><?= $item['hari'] ?></td>
            </tr>
            <?php
            }
        ?>
        </table>

        <hr>
        <h1>Daftar teman kesayangan</h1>
        <a href="tambah_teman.php>">Tambah Teman</a>
        <!-- Buat sama seperti di aats tapiii -->
        <!-- yang di ambil cuma nama -->

    </body>
</html>