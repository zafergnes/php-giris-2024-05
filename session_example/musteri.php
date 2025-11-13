<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    

    <?php

        include("baglanti.php");

        $sec="SELECT * FROM musteriler";

        $getir=$baglan->query($sec);

        if($getir->num_rows>0)
        {
            while($cek=$getir->fetch_assoc())
           {

                echo " 
                
                    <p>".$cek['ad']." ".$cek['soyad']."<img class='img' src=".$cek['foto']."></p>" ;

           } 
           
           
           
            
        }
        else{
            echo "Veritabanında hiç veri bulunamamıştır.";
        }
    ?>
</body>
</html>
<?php


?>