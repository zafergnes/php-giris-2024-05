<?php 

$bas = 1;
$bit = 7 ;

$fark = $bit - $bas;
 echo "<table border='5' bgcolor='aqua' width='700px' height='700'>"  ;
if($fark > 4)
{

    // fark 4 ten büyükse 2. satıra ihtiyaç var
    for($a=1; $a<11;$a++)
    {
        echo "<tr>";
        for($birinci_satirin_bas = $bas; $birinci_satirin_bas < $bas+5; $birinci_satirin_bas++)
        {
            echo "<td>$birinci_satirin_bas X $a =".$birinci_satirin_bas * $a."</td>";
        }
        echo "</tr>";
    }
   


    //2. sırada ihtiyaç varsa 2. satırın başlangıç ve bitiş hesapla
    for($a=1; $a<11;$a++)
    {  
        echo "<tr>";
        for($ikinci_satirin_basi = $bas+5; $ikinci_satirin_basi <=$bit; $ikinci_satirin_basi++)
        {
            echo "<td>$ikinci_satirin_basi X $a =".$ikinci_satirin_basi * $a."</td>";
        }
        echo "</tr>";
    }

}
else
{

    for($a=1; $a<11;$a++)
    {
        echo "<tr>";
        for($ikinci_satirin_basi = $bas; $ikinci_satirin_basi <=$bit; $ikinci_satirin_basi++)
        {
            echo "<td>$ikinci_satirin_basi X $a =".$ikinci_satirin_basi * $a."</td>";
        }
        echo "</tr>";
    }

}
?>

