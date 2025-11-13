<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

//! kullanıcıdan taban üs sayısını parametre olarak alan ve sonucu geri döndüren php fonksiyonunu yazınız!
//! soru 1 (25 PUAN)
function us_al($taban,$us)
{
    $sonuc=1;
    for($i=0; $i<$us; $i++)
    {
        $sonuc = $sonuc * $taban;
    }
    return $sonuc;
}
echo us_al(2,3);

echo "<br>";


//! kullanıcıdan alınan  değeri 5'le çarpıp 2'e bölen ve 5 ekleyip geri değer döndüren fonksiyonu yazınız
//!soru 2 (25 PUAN)

function hesap($verilensayi) //soruda fonksiyon adı vermediği sürece kafana göre yapabilirsin
{   
    $sonuc = ($verilensayi * 5) / 2 + 5;
    return $sonuc; 
}

echo hesap(4);

//! bir değişken oluşturup içine "mert" atayın  sonrasında ekrana bu değişkenin içinden rt sonucunu getirin ekrana yazdırın


"/*a, b ve c değişkenlerinin tanımlı olduğunu kabul ederek
Sonuç=a3b
c1 −2c
a İşlemini hesaplayıp ekrana SONUÇ=... şeklinde 
yazdırınız.*/"
?>
</body>
</html>