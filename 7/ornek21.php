<?php
    //diziler 
    $dizi_adi[0] = 15;
    $dizi_adi[1] = 33;
    $dizi_adi[2] = 35;
    $dizi_adi[3] = 9;

    print_r($dizi_adi); // diziyi array halinde yazdırır
    echo "<br>";
    for($i = 0;$i < count($dizi_adi);$i++)
    {
        echo $dizi_adi[$i] ."<br>";
        
    }

    foreach($dizi_adi as $key => $parca)
    {
        echo "index_no: $key  <br> value: $parca <br>";
    }

    echo "<br>";
    $isimler = array("selman","diyar","osman","ayse","olcay","samet","sema","mert","enes","berke","ramazan","ahmet");

    //print_r($isimler);
    echo "<br>";
    foreach($isimler as $key => $parca)
    {
        echo "index_no: $key  <br> value: $parca <br>";
    }

    echo "<br><br>";

    // sort($isimler);alfabetik olarak kucuten buyuge sıralar a-z/ sayısal olarak da yapar aynı işlemi
    //rsort($isimler); alfabetik olarak buyukten kucuge sıralar z-a 
    //krsort($isimler); diziyi olduğu gibi ters çevirir
    print_r($isimler);
    echo "<br><br>";

?>