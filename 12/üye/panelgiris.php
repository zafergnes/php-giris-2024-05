<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <form action="" method="post">
        <table>
            <tr>
                <td>
                    Kullanıcı Adı :
                </td>
                <td>
                    <input type="text" name="k_ad">
                </td>
            </tr>
            <tr>
                <td>
                    Şifre :
                </td>
                <td>
                    <input type="password" name="psw">
                </td>
            </tr>
            
        </table>
                <input type="submit" value="giriş">
    </form>
</body>
</html>
    <?php
        // $k_ad = @$_POST['k_ad'];
        // $psw = @$_POST['psw'];
        session_start();

        if(isset($_POST['k_ad'],$_POST['psw']))
        {
            if($_POST['k_ad'] == "admin" && $_POST['psw'] == "admin")
            {
                $_SESSION["admin"] = $_POST['k_ad'];
                header("location:panel.php");
            }
            else{
                echo "<script>alert('kullanıcı adı veya şifre yanlış')</script>";
            }
        }
                        
        
       
      

    ?>