<?php 

    //! Soru 1

    /*
     1 ile 100 arasında rastgele üretilen sayı 50'den
    küçükse %10'unu, 50'den büyükse %20'sini ekrana
    yandaki gibi yazdırınız.
    */

    $sayi = rand(0,100);

    if($sayi < 50)
    {
        echo "Random Üretilen Sayi  :".$sayi."<br>";
        echo  "İşlem Sonrası  Sayi  :".$sayi*0.1;
    }
    else
    {
        echo "Random Üretilen Sayi  :".$sayi."<br>";
        echo "İşlem Sonrası  Sayi  :".$sayi*0.2;
    }



    echo "<br><br>";

    //! Soru 2

    /*
    Aşağıdaki sayıları bir dizi olarak tanımlayıp
    bu dizideki en küçük sayıyı yandaki gibi ekrana
    yazdırınız.
    (12, 8, 14, 52, 4, 22, 43, 18)
    */

    $sayilar = [12,8,14,52,4,22,43,18];
    $enkucuk = $sayilar[0];
    $length = count($sayilar);

    for($i = 0 ; $i <$length; $i++)
    {
        if($sayilar[$i] < $enkucuk)
        {
            $enkucuk = $sayilar[$i];
        }
    }
    echo "Dizideki en küçük eleman  :".$enkucuk;

    echo "<br><br>";

    //! Soru 3

    /*
    1 ile 10 arasında rastgele üretilen sayının çarpım
    tablosunu aşşağıdaki  gibi yazdırınız.
    random üretilen sayi 5 iken
    5x1=5
    5x2=10
    5x3=15
    5x4=20
    5x5=25
    5x6=30
    5x7=35
    5x8=40
    5x9=45
    5x10=50
    */

    $rSayi = rand(1,10);

    for($i = 1; $i <=10; $i++)
    {
        echo "$rSayi x $i = ".$rSayi*$i."<br>";
    }

    echo "<br><br>";

    //! Soru 4

    /*
    Beş dersinizin adını bir dizi olarak
    tanımlayınız. foreach döngüsünü kullanarak bu
    dersleri sırasız liste (ul) olarak aşağıdaki gibi
    alt alta yazdırınız.
    (Matematik, Geometri, Edebiyat,
    İnternet Programcılığı, Din Kültürü)

    *Matematik
    *Geometri
    *Edebiyat
    *İnternet Programcılığı
    *Din Kültürü
    */

    $dersler = ["Matematik" , "Geometri" , "Edebiyat", "İnternet Programcılığı ", "Din Kültürü"];
     
    echo "<ul>";
    foreach($dersler as $ders)
    {
        echo "<li>$ders</li><br>";
    }
    echo "</ul>";

        echo "<br><br>";


    //! Soru 5

    /*
    İki açısı verilen bir üçgenin üçüncü açısını
    hesaplayıp aşağıdaki gibi ekrana yazdırınız.
    ($aci1=40; $aci=20;)

    Açı 1 = 40
    Açı 2 = 20
    Açı 3 = ?

    */

    $aci1 = 40 ;
    $aci2 = 20 ; 

    $aciToplam = $aci1 + $aci2;

    $aci3= 180- $aciToplam;

    echo "1.Açı = ".$aci1."<br>";
    echo "2.Açı = ".$aci2."<br>";
    echo "3.Açı = ".$aci3."<br>";

?>