
<?php

    //! session kullanımı

    session_start();
    $_SESSION["kul_ad"] = "admin";

    if($_SESSION["kul_ad"] = "admin")
    {
        echo "session oluşturuldu.";
    }
    else
    echo "session yok";
    

?>
