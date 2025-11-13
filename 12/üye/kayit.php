<?php

    $baglanti = new mysqli("localhost","root","","uye","3308");


    $k_ad = @$_POST['k_ad'];
    $psw = @$_POST['psw'];
    $email = @$_POST['email'];
    $d_gun = @$_POST['gun'];
    $d_ay = @$_POST['ay'];
    $d_yil = @$_POST['yil'];

    if($k_ad )
    {
        $sorgu = $baglanti->query("insert into uyeler (k_ad,psw,email,d_gun,d_ay,d_yil) VALUES('$k_ad','$psw','$email','$d_gun','$d_ay','$d_yil')");
    }

    if($baglanti->errno > -1)
    {
        die(" <h1>Kayıt Başarılı :)</h1> ");
    }
    

    

    



?>