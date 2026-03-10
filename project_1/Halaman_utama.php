<?php include 'Admin/proses.php'?>
<html>
    <head>
        <title>Kontak Pribadi</title>
        <link rel="stylesheet" href="p.css">
    </head>
    <body>
        <div class="judul">
            <h1>Kontak</h1>
        </div>
        <div class="headerbox">
            <input type="text" placeholder="Search..." id="searchName" onkeyup="searchName()">
        </div>
        <div class="kotak">
            <table id="nametable" border="1">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>No Telp</th>
                    <th>Catatan</th>
                    <th colspan="2">Aksi</th>
                </tr>
                <?php
                    $num = 1;
                    foreach(tampil() as $z){
                    ?>
                        <tr>
                            <td><?= $num; ?></td>
                            <td><?= $z['nama']; ?></td>
                            <td><?= $z['no_wa']; ?></td>
                            <td><?= $z['catatan']; ?></td>
                            <td>
                                <a href="Admin/hapus.php?id_kontak=<?= $z['id_kontak']; ?>" class="hapus">Hapus</a>
                            </td>
                            <td>
                                <a href="Admin/rubah.php?id_kontak=<?= $z['id_kontak']; ?>" class="edit">Edit</a>
                            </td>
                        </tr>
                        <?php 
                        $num++;
                    }
                ?>
            </table>
        </div>
        <div class="tambah">
            <a href="Admin/tambah.php" class="tombol"></a>
        </div>
        <script>
            function searchName() {
            let input = document.getElementById("searchName");
            let filter = input.value.toLowerCase();
            let table = document.getElementById("nametable");
            let tr = table.getElementsByTagName("tr");
            for (let i = 1; i < tr.length; i++) {
                let td = tr[i].getElementsByTagName("td")[1];
                if (td) {
                    let textValue = td.textContent || td.innerText;
                    if (textValue.toLowerCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
        </script>
    </body>
</html>