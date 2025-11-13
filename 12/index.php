<?php

    for($i=0; $i<10; $i++)
    {
        $dizi[$i] = rand(1,50);
        echo $dizi[$i]."<br>";
    }
    $indexno=0;
    $min=51;
    for($i=0; $i<10; $i++)
    {
        if($dizi[$i] < $min)
        {
            $min = $dizi[$i];
            $indexno=$i+1;
        }
        
    }

    echo "<b>Dizinin en  küçük sayısı : ".$min." <br> Index numarası : ".$indexno."</b>";

    echo "<br>";
    echo "<br>";
    echo "<br>";

    //! example 2
    $en_kucuk=51;
    $index=0;
    for($i=0; $i<10; $i++)
    {
        $sayi= rand(1,50);
        echo $sayi."<br>";
        if($sayi < $en_kucuk)
        {
            $en_kucuk = $sayi;
            $index=$i+1;
        }
        
    }

    echo "<b>Dizinin en  küçük sayısı : ".$en_kucuk." <br> Index numarası : ".$index."</b>";
?>