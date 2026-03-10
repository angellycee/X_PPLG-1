<?php
function cek_data($data){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] == NULL){
            return 0;
        }else{
            return $_GET[$data];
        }

    }else{
        return 0;

    }
}

function Luas_Persegi($Sisi){
    return cek_data($Sisi) * cek_data($Sisi);
}

function Luas_Lingkaran($jari){
    return cek_data($jari) * cek_data($jari) * pi();
}
function luas segitiga($alas, $tinggi){
    return (cek_data($alas) * cek_data($tinggi))/2
}
?>