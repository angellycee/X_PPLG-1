<?php
    function cek_data($data){
        if(isset($_POST[$data]) == true){
        if($_POST[$data] == NULL){
        return 0;
        }else{
        return $_POST[$data];
        }
        }else{
        return 0;
        }
    }

    function db(){
        $koneksi = mysqli_connect(
        "localhost",
        "root",
        "",
        "kontak"
        );
        if($koneksi -> connect_errno == 1){
        return $koneksi -> connect_errno;
        }else{
        return $koneksi;
        }
    }

    function tampil(){
        $query = "SELECT * FROM kontak";
        $data = mysqli_query(db(), $query);
        return $data;
    }
    function tambah($nama,$no_wa,$catatan){
        $query = "INSERT INTO kontak (id_kontak, nama, no_wa, catatan) 
            VALUES (NULL, '$nama', '$no_wa', '$catatan')";
        mysqli_query(db(),$query);
        ?>
        <script>
            alert("Kontak telah ditambah! 😎");
            location.href= "../Halaman_utama.php"
        </script>
        <?php
    }

    function rubah($id, $nama, $no_wa, $catatan){

        $query = "UPDATE kontak 
                SET nama='$nama',
                    no_wa='$no_wa',
                    catatan='$catatan'
                WHERE id_kontak='$id'";

        mysqli_query(db(), $query);

        ?>
        <script>
        alert("Kontak telah diubah! 😉");
        location.href="../Halaman_utama.php";
        </script>
        <?php
    }

        if(cek_data("dor") == "kirim"){
        tambah(
            cek_data("nama"),
            cek_data("no_wa"),
            cek_data("catatan")
        );
        }else if(cek_data("dor") == "Update"){
        rubah(
            cek_data("id_kontak"),
        cek_data("nama"),
        cek_data("no_wa"),
        cek_data("catatan")
        );
        }
?>