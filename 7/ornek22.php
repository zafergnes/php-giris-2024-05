<?php
    // bir kelimenin palindrom olup olmadığını bulan kodu yazınız
    $kelime = "efe";
    $metin = "abbaa";
    echo strlen($metin)."<br>";
    echo substr($metin,0,1)."<br>";

    if(strrev($kelime)==$kelime){
        echo "$kelime kelimesi palindrom kelimedir"."<br>";
    }
    else{
        echo "palindrom değil";
    }

    //hazır fonksiyon kullanmadan yapma yontemi
    $isaretci = "var";
    $u =strlen( $metin);
    for($i = 0;$i< floor($u/2); $i++){
        $u--;
        if(substr($metin,$i,1) != substr($metin,$u,1)){
            $isaretci = "yok";
            break;
        }
        
        
    }
    if($isaretci == "var"){
        echo "$metin ifaddesi bir palindrom kelimedir";
    }
    else{
        echo"$metin ifadesi palindrom kelimde değildir";
    }
    echo "<br><br>";
    $dizi = [str_split($metin)];
    $ters = [krsort($dizi)];
    if($dizi == $ters){
        echo "palindrom kelime";
    }
    else{
        echo "degil";
    }


?>