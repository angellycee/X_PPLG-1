<?php
$a = "Angel"; //variabel
echo $a; //menampilkan
echo "<br>";

class Mobil {

    //access modifier
    //variable = attribute
    public $merek = "fortuner";

    // function = methods
    function jalan($move){
        return $move;
    }
}

// instansiasi = instance
$a = new Mobil;

// object
echo $a->merek;
echo "<br>";
echo $a-> jalan("jalan ke kanan");

?>