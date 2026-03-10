<!-- How to use looping for, for list -->

<? php

// syntax = tata cara d+coding yang benar
// for (start from, rules, step)

// cara operator assigment
// variabel = variabel + berapa
// variabel+=berapa
// variabel++ (khusus untuk 1 saja) 

$cerah = ["merah","kuning","biru"];
$gelap = ["hitam","coklat","ungu"];

// tipe data map
$jadwal = [
    "nama" => "Mr Geza",
    "pelajaran" => "BK",
    "hari" => "kamis"
];

// cara panggil tipe data map
echo $jadwal['pelajaran'], "<br>";

for ($a = 1; $a < 6; $a+=1){
    echo $a;
    echo "<br>;
}

?>