<?php 

    $sunucu = "localhost";
    $sunucu_kul_ad = "root";
    $sunucu_sifre = "";
    $sunucu_db_ad = "session_example";
    $sunucu_port = "3306";


    $baglan  = mysqli_connect($sunucu,$sunucu_kul_ad,$sunucu_sifre,$sunucu_db_ad,$sunucu_port);

    if(!$baglan)
    {
        die("Veri tabanı bağlantısı başarısız.".mysqli_connect_error());
    }

?>