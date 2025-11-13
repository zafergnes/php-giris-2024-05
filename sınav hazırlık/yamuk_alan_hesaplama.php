<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="" method="GET">
   Üst Taban: <input type="text" name="ust"><br>
    Alt Taban :<input type="text" name="alt"> <br>
   Yükseklik: <input type="text" name="yukseklik"> <br>
    <input type="submit" value="Hesapla" >
   <br> </form>
    <?php 
    // (a+c).h/2
    $ust_taban=@$_GET['ust'];
    $alt_taban = @$_GET['alt'];
    $yukseklik= @$_GET['yukseklik'];

    echo "Sonuç:".($alt_taban + $ust_taban) * $yukseklik / 2 ;

    ?>
</body>
</html>