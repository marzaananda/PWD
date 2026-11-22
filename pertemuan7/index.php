<?php
require_once 'Kucing.php';
require_once 'Anjing.php';


$kucing = new Kucing();
$kucing->setNama("Mochi");
$kucing->setUmur(2);


$anjing = new Anjing();
$anjing->setNama("Bruno");
$anjing->setUmur(4);


echo "<h2>Data Hewan</h2>";

echo "<strong>Data 1:</strong><br>";
echo "Nama  : " . $kucing->getNama() . "<br>";
echo "Umur  : " . $kucing->getUmur() . " tahun<br>";
echo "Jenis : " . get_class($kucing) . "<br>";
echo "Suara : " . $kucing->getSuara() . "<br><br>";

echo "<strong>Data 2:</strong><br>";
echo "Nama  : " . $anjing->getNama() . "<br>";
echo "Umur  : " . $anjing->getUmur() . " tahun<br>";
echo "Jenis : " . get_class($anjing) . "<br>";
echo "Suara : " . $anjing->getSuara() . "<br>";
?>
