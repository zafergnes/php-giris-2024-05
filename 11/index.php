<?php 
$baglanti = new mysqli("localhost","root","","ogrenci");



$sorgu = $baglanti->query("select 
ogr.id as id ,
ogr_no,
adsoyad,
resim,
bolumadi from ogr , bolum
where ogr.bolum_id=bolum.id");


while($cikti = $sorgu->fetch_array())
{
	echo "id: " . $cikti["id"]."<br>";
    echo "Ögrenci Numarası: ".$cikti["ogr_no"]."<br>";
    echo "Adi Soyadi: " ." ".  $cikti["adsoyad"]."<br>";
	
	$resimyol = $cikti["resim"];
	echo "<img src='img/$resimyol' width='150'><br>";
	
    echo "Bölüm Adi: " . $cikti["bolumadi"]."<br><br>";
}
$sorgu->close();
$baglanti->close();

?>