
    
<?php

    //! session kullanımı

    session_start();
    session_destroy();
    if(@$_SESSION["kul_ad"] != "admin")
    {
        echo "session yok.";
    }
   
    

?>
