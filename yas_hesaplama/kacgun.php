<?php



$buyil= date('Y'); //2024
$buay = date('m'); //10
$bugun =date('d'); //14

$mucizegun=9;
$mucizeay=10;
$mucizeyil=2023;

$ilkgun="$mucizeyil-$mucizeay-$mucizegun";
$gunceltarih="$buyil-$buay-$bugun";

$ilkgun= new DateTime($ilkgun);
$gunceltarih= new DateTime($gunceltarih);

$gun= $ilkgun->diff($gunceltarih);

echo $gun->days ."  gündür beraberiz.<b> Seni çok seviyorum.</b> Çok şanslı olduğumun farkındayım,bunu hangi gün okumak istersen oku <3";




?>