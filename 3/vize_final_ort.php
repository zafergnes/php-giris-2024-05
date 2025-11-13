<?php 
    echo "Not Hesaplama <br></br>";

    $vize = 60;
    $final=80;

    /* 
        0 - 30 F
        31- 50 E
        51- 70 D
        71- 80 C
        81- 90 B
        91-100 A  */

    $ort =$final*0.6 +$vize * 0.4;

    if($ort<0){ 
        echo "Hatalı Giriş Yaptınız ";
    }
    else if ($ort>= 0 and $ort<31){
        echo "Harf Notu 'F'";
    }
    else if ($ort>= 31 and $ort<51){
        echo "Harf Notu 'E'";
    }

    else if ($ort>= 51 and $ort<71){
        echo "Harf Notu 'D'";
    }

    else if ($ort>= 71 and $ort<81){
        echo "Harf Notu 'C'";
    }

    else if ($ort>= 81 and $ort<91){
        echo "Harf Notu 'B'";
    }

    else if ($ort>= 91 and $ort<=100){
        echo "Harf Notu 'A'";
    }
    else{
        echo "Hatalı Giriş Yaptınız";
    }
    



?>