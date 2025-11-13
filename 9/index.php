<?php

    // tarih vs

    echo date('d.m.Y H:i:s'); //25.11.2024   6:36:25

    echo "<br>";

    echo 'Saat:  ' . date('H:i');  //saat 6:36

    echo "<br>";

    echo date('d F Y l'); // 25 November 2024 Monday

    echo "<br>";

    strtotime('2024-08-03');
    echo "<br>";

    strtotime('12:02:59');
    echo "<br>";


    strtotime('-1 week');

    echo "<br>";    echo "<br>";

    $gunler = array(
        'Pazartesi',
        'Salı',
        'Çarşamba',
        'Perşembe',
        'Cuma',
        'Cumartesi',
        'Pazar'
    );

    $aylar= array(
        'Ocak',
        'Şubat',
        'Mart',
        'Nisan',
        'Mayıs',
        'Haziran',
        'Temmuz',
        'Ağustos',
        'Eylül',
        'Ekim',
        'Kasım',
        'Aralık'
    );

    
    echo date('N'). '---'; // ayın gününü 7 ye modlayıp verir ör: pazartesiyi 1 olarak verir
    echo "<br>";

    $ay = $aylar[date('m')-1];

    $gün= $gunler[date('N')-1];

    echo date('j')." ". $ay. date('Y')." " . $gün ." ". date('H:i:s');
    // örnek sonuc: 3 Ağustos 2013 Cumartesi 02:19:18
    echo " ";
    echo date('l');
    echo "<br>";

    switch(date('l'))
    {
        case 'Monday':
            echo "Pazartesi";
            break;

            //:...
    }


?>