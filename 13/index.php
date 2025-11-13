<?php
        //! Soru 1
        /*  1 ile 10 arasında rastgele  üretilen sayı tek ise küpünü, çift ise karesini yandaki gibi ekrana
         yazdırınız.
         */

         $sayi = rand(0,10);
         if($sayi % 2 == 0)
         {
            echo "Random Üretilen Sayi  : ".$sayi."<br>";
            $sayi= $sayi * $sayi;
            echo "Sayı Çift Karesini Aldık : ".$sayi;
         }
         else
         {
            echo "Random Üretilen Sayi  : ".$sayi."<br>";
            $sayi= $sayi * $sayi * $sayi;
            echo "Sayı Tek Küpünü Aldık  : ".$sayi;
         }



        echo "<br><br>";
         //! Soru 2
         /* Aşağıdaki sayıları bir dizi olarak tanımlayıp
            bu dizideki en büyük sayıyı yandaki gibi
            ekrana yazdırınız.
            (12, 8, 14, 52, 4, 22, 43, 18) 
        */

        $sayilar = [12,8,13,52,4,22,43,18];
        $enbuyuk = 0;
        $length = count($sayilar);
        for($i = 0 ; $i < $length; $i++)
        {
            if($sayilar[$i] > $enbuyuk)
            {
                $enbuyuk = $sayilar[$i];
            }
        } 
        echo "Dizide en büyük eleman  : ".$enbuyuk;

    echo "<br><br>";


    //! Soru 3
    /* 41 ile 100 arasındaki sayılardan 7'ye bölünebilen
    sayıları yandaki gibi ekrana yazdırınız. */

        for($i= 41; $i<=100; $i++)
        {
            if($i % 7 == 0)
            {
                echo "Sayı : ".$i."<br>";
            }
        }


    echo "<br><br>";

    //! Soru 4
    /*Cuma'ya kadar olan günleri bir dizi olarak
    tanımlayınız. foreach döngüsünü kullanarak bu
    dizideki günleri açılır listeye yandaki gibi
    ekleyiniz.
    (Pazartesi, Salı, Çarşamba, Perşembe, Cuma) 
    */

        $gunler = ["Pazartesi","Salı","Çarşamba","Perşembe","Cuma"];
        echo "<select>" ;
        foreach($gunler as $gun)
        {
            echo "<option>$gun</option>";
        }
        echo "</select>";


    echo "<br><br>";

    //! Soru 5

    /*Üç açısı verilen bir dörtgenin dördüncü açısını
    hesaplayıp yandaki gibi ekrana yazdırınız.
    ($aci1=80; $aci2=100; $aci3=130;)
    Dörgenin iç açıları toplamı : 360 derece
    */
    
    $aci1= 80;
    $aci2= 100;
    $aci3 = 130;
    
    $acilarToplam= $aci1 + $aci2 + $aci3;
    echo "1.Açı :".$aci1."<br>"; 
    echo "2.Açı :".$aci2."<br>"; 
    echo "3.Açı :".$aci3."<br>"; 
    echo "4. Açı  : ". 360 - $acilarToplam."<br>";
    




    echo "<br><br>";
?>