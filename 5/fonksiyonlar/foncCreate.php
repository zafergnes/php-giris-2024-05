<?php 
        //! üssünü al
    function us_al($taban,$us)
    {
        $t=1;
        for($i=0;$i<$us;$i++)
        {
            $t= $t * $taban;
        }
        return $t;
    }

    $gelensonuc = us_al(8,2);
    echo $gelensonuc;
    echo "<br>";



    //!  faktoriyel hesaplama
    function faktoriyel_hesaplama($sayi)
    {
        $t=1;
        for($i=2;$i<=$sayi;$i++)
        {
            $t= $t * $i;
        }
        return $t;
    }

    $gelensonuc2 = faktoriyel_hesaplama(5);
    echo $gelensonuc2;
    echo "<br>";

?>