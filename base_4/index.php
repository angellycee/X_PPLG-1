<?php
include 'connect.php';

$data = mysqli_query(
    $db,
    "SELECT * FROM jadwal"
);

// List satu dimensi
$jadwal = [
    "Sejarah",
    "Cloud Computing",
    "Diskrit",
    "Digital Marketing",
    "Kriminologi"
];

// List multidimensi
$buah = [
    ["Kiwi","Melon","Anggur Ijo"],
    ["Pear","Apel","Klengkeng"]
];
// kiwi
// melon
// anggur iji

echo $buah[0][2];
echo "<br>";
echo $buah[0][1];
echo "<br>";
echo $buah[0][2];
echo "<br>";

for ($a = 0; a$ <= 2; $a++){
    echo $a;
    echo "<br>";
}
?>

<html>
<head>
    <title>Mengambil data dari database</title>
</head>
<body>

</body>
</html>
