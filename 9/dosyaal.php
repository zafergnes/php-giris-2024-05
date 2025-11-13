<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php

    if(isset($_FILES['dosya']))
    {
        
        $hata = $_FILES['dosya']['error'];
    
    if($hata != 0)
    {
        echo "Yüklenirken bir hata oluştu";
    }
    else
    {
        $boyut = $_FILES['dosya']['size'];
        if($boyut > (1024*1024*3))
        {
            echo "Dosya boyutu 3MB den büyük olamaz.";
        }
        else
        {
            $tip = $_FILES['dosya']['type'];
            $isim = $_FILES['dosya']['name'];
            $uzanti = explode('.',$isim);
            $uzanti = $uzanti[count($uzanti)-1];
            if($tip != 'image/jpeg' || $uzanti !='jpg')
            {
                'Yanlızca JPG dosyaları gönderebilirsiniz.';
            }
            else
            {
                $dosya = $_FILES['dosya']['tmp_name'];
                copy( $dosya, 'dosyalar/' . $_FILES['dosya']['name']);
                echo 'Dosyanız upload edildi!';
                echo "<br> Fotografınız <br>";
                echo "<img src='dosyalar/".$_FILES['dosya']['name']."'width='500'";
            } 
        }
    }
    }

?>
</body>
</html>