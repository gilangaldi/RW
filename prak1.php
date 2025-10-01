<?php
//variabel array
$data = [
    "nama" => "Gilang",
    "umur" => 20,
    "jurusan" => "Informatika",
    "hobi" => ["mendengarkan musik", "badminton"]
];

//Encode ke format JSON
$jsonData = json_encode($data, JSON_PRETTY_PRINT);
echo "<h3>Hasil Encode (JSON)</h3>";
echo "<pre>$jsonData</pre>";

//Decode JSON ke bentuk PHP Object
$obj = json_decode($jsonData, false);
echo "<h3>Hasil Decode ke Object</h3>";
echo "Nama: " . $obj->nama . "<br>";
echo "Umur: " . $obj->umur . "<br>";
echo "Jurusan: " . $obj->jurusan . "<br>";
echo "Hobi Pertama: " . $obj->hobi[0] . "<br>";

//Decode JSON ke bentuk PHP Array
$arr = json_decode($jsonData, true);
echo "<h3>Hasil Decode ke Array</h3>";
echo "Nama: " . $arr["nama"] . "<br>";
echo "Umur: " . $arr["umur"] . "<br>";
echo "Jurusan: " . $arr["jurusan"] . "<br>";
echo "Hobi Kedua: " . $arr["hobi"][1] . "<br>";
?>