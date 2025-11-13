<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php 

    $meyveler = ["armut","elma","muz","kavun","karpuz","çilek"];

    $sayi = count($meyveler);

    for ($i=0; $i <$sayi; $i++) { 
        echo $meyveler[$i];
        echo "<br>";
    }

    $meyveler[] ="portakal";    //diziye veri ekleme


    echo "<br>";
    foreach ($meyveler as $key => $value) {
        echo $meyveler[$key];
        echo "<br>";
    }

    echo "<br>";
    echo "<br>";

    var_dump($meyveler);



    ?>
</body>
</html>