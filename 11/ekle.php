<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Öğrenci Kayıt</title>
</head>
<body>
    <form action="" method="post">
        <input type="text" name="adsoyad" placeholder="Adınız Soyadınız"> <br>
        <input type="number" name="ogr_no" placeholder="Öğrenci Numaranız"> <br>
        <input type="text" name="resim" placeholder="Resminizin Adı"> <br>
        <input type="number" name="bolum_id" placeholder="Bölümünüzün adı">
        <input type="submit"  value="Kaydet">
    </form>
</body>
</html>

<?php

    $adsoyad=@$_POST['adsoyad'];
    $ogr_no=@$_POST['ogr_no'];
    $resim=@$_POST['resim'];
    $bolum_id=@$_POST['bolum_adi'];
    $baglanti = new mysqli("localhost","root","","ogrenci");

    if($adsoyad && $ogr_no && $resim && $bolum_id !=null){
    $sorgu = $baglanti->query("insert into ogr(adsoyad,ogr_no,resim,bolum_id) VALUES('$adsoyad','$ogr_no','$resim','$bolum_id')");
    }
    else{
        echo "<b>Alanları Doldurunuz</b>";
    }

    if($baglanti->errno > 0)
    {
        die("<b>Bilgiler başarılı bir şekilde kaydedildi.</b>");

    }
    if($adsoyad && $ogr_no && $resim && $bolum_id !=null){
    echo "<p><b>Bilgiler başarıyla kaydedildi </b></p>";
    }
    $baglanti->close();
?>