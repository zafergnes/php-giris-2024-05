<?php
$secilen_durum= @$_GET['durum'];
$secilen_icecek=@$_GET['icecek'];
$ucret=0;
$tavuk=0;
$et=0;
$icecek=0;
if($secilen_durum=1.1)
{
    $ucret = 50;
    $ucret = $ucret + $tavuk;}
else if($secilen_durum=1.2)
{$tavuk=10;
    $ucret =$ucret + $tavuk;}
if($secilen_durum=2.1)
{$et=100;
    $ucret =$ucret + $et;}
else if($secilen_durum=2.2)
{$et=200;
    $ucret =$ucret + $et;}

if($secilen_icecek=1.1)
{$icecek=10;
    $ucret =$ucret + $icecek;}
else if($secilen_icecek=1.2)
{$icecek=20;
    $ucret =$ucret + $icecek;}

if($secilen_icecek=2.1)
{$icecek=30;
    $ucret =$ucret + $icecek;}
else if($secilen_icecek=2.2)
{$icecek=60;
    $ucret =$ucret + $icecek;}

echo "Tutar:".$ucret;

?>