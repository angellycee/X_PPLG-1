<?php
    // $a == 9;
    // ternary operator
    // echo ($a == 10) ? "Angka sepuluh" : "Bukan angka sepuluh!";
    // $a= 9;
    // if ($a == 10){
    //     echo "Angka sepuluh!";
    // }else{
    //     echo "Bukan angka sepuluh!";
    // }

    $rp = $dollar = $baht = $yen = 0;

    function cek_data($data){
        return (isset($_GET[$data]) == TRUE) ? ($_GET[$data] == NULL) ? 0 :$_GET[$data] : 0;
    }

    //fungsi
    // konversi dari Rupiah
    function konversi_rp($rupiah){
    global $rp,$dollar,$baht,$yen;
    $rp = $rupiah;
    $dollar = $rupiah * 0.000059;
    $baht = $rupiah * 0.0018;
    $yen = $rupiah * 0.0093;
    }

    // konversi dari Dollar
    function konversi_dl($dl){
    global $rp,$dollar,$baht,$yen;
    $dollar = $dl;
    $rp = $dl * 16974;
    $baht = $dl * 31.19;
    $yen = $dl * 158.01;
    }

    // konversi dari Baht
    function konversi_bt($bt){
    global $rp,$dollar,$baht,$yen;
    $baht = $bt;
    $rp = $bt * 539;
    $dollar = $bt * 0.032;
    $yen = $bt * 4.95;
    }

    // konversi dari Yen
    function konversi_y($y){
    global $rp,$dollar,$baht,$yen;
    $yen = $y;
    $rp = $y * 108.82;
    $dollar = $y * 0.0065;
    $baht = $y * 0.20;
    }

    //logika
    if (cek_data("dor") == "rp"){
        konversi_rp(cek_data("rupiah"));
    }elseif (cek_data("dor") == "dl"){
    konversi_dl(cek_data("dollar"));
    }elseif (cek_data("dor") == "bt"){
    konversi_bt(cek_data("baht"));
    }elseif (cek_data("dor") == "y"){
    konversi_y(cek_data("yen"));
    }



?>