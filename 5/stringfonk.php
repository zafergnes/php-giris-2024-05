<?php

    //? kelimeyi harflere ayırma
    //! 1.parametre string ifade veya string değişkenin adı 
    //! 2.parametre kesme işleminin başlayacağı index
    //! 3.paramtre kesme işleminin biteceği index

    $isim = "merve";

    echo substr($isim, 0,1); echo "<br>";
    echo substr($isim, 0,2); echo "<br>";
    echo substr($isim, 0,3); echo "<br>";
    echo substr($isim, 0,4); echo "<br>";
    echo substr($isim, 0,5); echo "<br>";
    echo "<br>";




    //? cümleyi kelimelere ayırma
    
    //! 1.parametrede parçalama işlemini neye göre yapacağımızı belirliyoruz.

    //! 2. parametrede parçalama işlemini yapacağımız string ifadeyi belirliyoruz.
    $yemek="kaşarlı sucuklu pastırmalı jambon";

    $parcalar = explode(" ", $yemek);

    echo $parcalar[0]; //! kaşarlı
    echo "<br>";
    echo $parcalar[1]; //! sucuklu
    echo "<br>";
    echo $parcalar[2]; //! pastırmalı
    echo "<br>";
    echo $parcalar[3]; //! jambon
    echo "<br>";
    echo "<br>";
    echo "<br>";
    echo "<br>";


    //? cümleyi kelimelere ayırma 2 && list kullanımı

    $data ="foo:*:1023:1000::/home:foo/:/bin/sh";
    list($bir,$iki,$uc,$dort,$bes,$alti,$yedi) = explode(":",$data);

    echo $bir;
    echo "<br>";
    echo $iki;
    echo "<br>";
    echo $uc;
    echo "<br>";
    echo $dort;
    echo "<br>";
    echo $bes;
    echo "<br>";
    echo $alti;
    echo "<br>";
    echo $yedi;
    echo "<br>";


    
?>