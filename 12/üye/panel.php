<!DOCTYPE html>
<html>
<head>
<style>
#customers {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  border: 1px solid #ddd;
  padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #04AA6D;
  color: white;
}
</style>
</head>
<body>

<h1>ÜYELER</h1>

<table id="customers">
  <tr>
    <th>Kullanıcı Adı </th>
    <th>Şifre</th>
    <th>E-mail</th>
    <th>Doğum Tarihi</th>
  </tr>
    <?php
        $baglan = new mysqli("localhost","root","","uye","3308");
        session_start();
        if($_SESSION["admin"]=="")
        {
        echo "<script>window.location.href='cikis.php'</script>";
        }
        else{
            echo "<b>HOŞGELDİN  : ".$_SESSION['admin']."</b>";
            $getir="SELECT * FROM uyeler";
            echo "<br>";
            echo "<a href='cikis.php'> ÇIKIŞ YAP </a><br><br>";
            $sonuc=$baglan->query($getir);
            
            if($sonuc->num_rows>0)
            {
                while($cek=$sonuc->fetch_assoc())
                {
                    echo "
                    <tr>
                    <td>".$cek['k_ad']."</td>
                    <td>".$cek['psw']."</td>
                    <td>".$cek['email']."</td>
                    <td>".$cek['d_gun'],' '.$cek['d_ay'],' '.$cek['d_yil']."</td>
                ";
                }
            }
            else{
                echo "Veritabanında kayıtlı hiçbir veri bulunamamıştır.";
            }
        }



    ?>
  
</table>

</body>
</html>


