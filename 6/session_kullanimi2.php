
    
<?php

    //! session kullanımı

    session_start();

    if($_SESSION["kul_ad"] = "admin")
    {
        echo "session içerisinde ".$_SESSION["kul_ad"]." bulunmaktadır.";
        
    }
    else
        echo "session yok";
    

?>
