<?php 

    $metin="selman";
    $length=strlen($metin);

    echo "<center>";

    for($i=1; $i<=$length; $i++)
    {   
        
        echo substr($metin,0,$i);
        echo "<br>";
    }    



?>