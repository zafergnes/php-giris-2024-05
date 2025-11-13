<?php

include('baglanti.php');    

    $ad = @$_POST['ad'];
    $soyad = @$_POST['soyad'];
    $img = @$_POST['img'];
    echo $img;
    $add ="INSERT INTO musteriler(ad,soyad,foto) VALUES ('".$ad."','".$soyad."','".$img."')";

    if(empty($add))
    {
        die("Veriler Boş olmamalı");
    }
    if($ad !="" && $soyad != "" && $img !="")
    {
        if($baglan->query($add))
        {
        echo "Kayıt Başarılı";
        header("location:musteri.php");
        }
        else{
        echo "Hata oluştu";
        }
    }
    



?>