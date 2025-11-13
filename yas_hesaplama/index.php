<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yaş Hesaplama</title>
</head>
<body>
    
    <form action="" method="GET">
        Doğum Tarihiniz : <input type="date" name="dg">
        
        <input type="submit">
        <br><br>
    </form>



    <?php

        $buyil=date('Y');
        $buay=date('m');
        $bugun=date('d');

        $dogumtarihi = @$_GET['dg'];
        // echo $dogumtarihi;


        @$gunayyil= explode("-",$dogumtarihi);

        $yil = $gunayyil[0];
        $ay = $gunayyil[1];
        $gun =$gunayyil[2];
            
        
            //! ŞARTLAR

         if ($buyil>=$yil) 
         {
            $farkyil=$buyil-$yil;
         }

         if ($buay>$ay) {
            $farkay = $buay - $ay;

            if($bugun==$gun)
            {
                $farkgun = 0;
            }
            else if($bugun>$gun)
            {                                       //!     GÜN HESABI
                $farkgun =$bugun-$gun;
            }
            else if($bugun<$gun)
            {
                $farkgun= 30 + ($bugun-$gun);
                $farkay--;
            }
         }

         if($buay==$ay)
         {

            $farkay=0;
            if ($buay>$ay) 
            {
                $farkay = $buay - $ay;
    
                if($bugun==$gun)
                {
                    $farkgun = 0;
                }
                else if($bugun>$gun)
                {                                       //!     GÜN HESABI
                    $farkgun =$bugun-$gun;
                }
                else if($bugun<$gun)
                {
                    $farkgun= 30 + ($bugun-$gun);
                    $farkay--;
                }
            }
         }
         if($buay<$ay)
         {
            $farkyil=$buyil - $yil - 1;
            $farkay=$buay; 

            if ($buay>$ay) 
            {
                $farkay = $buay - $ay;
    
                if($bugun==$gun)
                {
                    $farkgun = 0;
                }
                else if($bugun>$gun)
                {                                       //!     GÜN HESABI
                    $farkgun =$bugun-$gun;
                }
                else if($bugun<$gun)
                {
                    $farkgun= 30 + ($bugun-$gun);
                    $farkay--;
                }
            }
         }


        echo "Yaşınız :".$farkyil;
        echo "<br><br>";

        echo "Detaylı";
        echo "<br>";
        echo $farkyil." YIL ".$farkay." AY ".$farkgun." GÜN ";
    ?>
</body>
</html>