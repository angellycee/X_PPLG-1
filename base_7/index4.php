<?php
function cek_data($data){
    if(isset($_GET[$data]) == true){
        return $_GET[$data];
    }else{
        return "0";
    }
}

function hasil($a, $b){
    if ($cek_data("dor") == "tambah"){
        return cek_data ($a) + cek_data ($b);
    }else if($cek_data("dor") == "Kurang"){
        return cek_data ($a) - cek_data ($b);
    }else if($cek_data("dor") == "kali"){
        return cek_data ($a) * cek_data ($b);
    }else if($cek_data("dor") == "Bagi"){
        return cek_data ($a) / cek_data ($b);
    }

}


?>
<html>
    <head>
        <title>Calculator</title>
    </head>
    <body>
        <h1>Angka 1 = <?php echo cek_data("angka1"); ?></h1>
        <h1>Angka 2 = <?php echo cek_data("angka2"); ?></h1>
        <h1>Hasil = <?php echo hasil("angka1","angka2"): ?> </h1>
        <hr>
        <form action="" method="get">
            <label>Angka pertama</label>
            <input type="number" name="angka1">
            <label>Angka kedua</label>
            <input type="number" name="angka2">
            <input type="submit" name="dor" value="tambah">
            <input type="submit" name="dor" value="kurang">
            <input type="submit" name="dor" value="kali">
            <input type="submit" name="dor" value="bagi">
        </form>

    </body>
</html>