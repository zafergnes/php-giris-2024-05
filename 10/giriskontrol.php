<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 

    $k_ad= @$_GET['k_ad'];
    $sifre= @$_GET['psw'];

    session_start();

    $_SESSION["giris"] = $k_ad;

     if($_SESSION["giris"] == "admin")
    {
         echo "<ul>
        <li>  Admin  </li>
        <li>  Sen </li>
        <li>  Çok </li>
        <li>  Yasa </li>
        </ul>" ;
    }
    else
    {
        echo "<ul>
        <li>  Siteye  </li>
        <li>  Hoşgeldin </li>
        </ul>" ;
    }

    ?>

</body>
</html>