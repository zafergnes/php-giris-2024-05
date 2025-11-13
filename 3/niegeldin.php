<?php 
$k_Ad = @$_GET['k_Ad'];
$pw = @$_GET['pw'];

if($k_Ad == "admin" and $pw == "admin")
{
    echo "Merhaba  ".$k_Ad;
}
else if($k_Ad == "admin" || $pw != "admin")
{
    echo "Kullanıcı Adınız veya Şifreniz Hatalı";
}

else if($k_Ad != "admin" )
{
    echo "Hoşgeldiniz Sistemde Hesabınız Bulunmadı Üye olmak İstermisiniz?";
}


?>