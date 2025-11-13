<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <script>
        function validateForm() {
            if(document.getElementById('k_ad')=="")
            {
                alert("Lütfen Alanları Doldurun");
                return false;
            }
            
           
            else if (!document.getElementById('kabul').checked) {
              alert("Lütfen şartları kabul edin.");
              return false;
            }
            else
            {
                
            }
            return true;
  }
    </script>
    
    <form action="kayit.php" method="post" onsubmit="return validateForm()">
        <h3>ÜYE OL</h3>
        <table>
            <tr>
                <td>
                   Kullanıcı Adı :
                </td>
                <td>
                <input type="text" id="k_ad" name="k_ad">
                </td>
            </tr>
            <tr>
                <td>
                    Şifre : 
                </td>
                <td>
                    <input type="password" id="psw" name="psw">
                </td>
            </tr>
            <tr>
                <td>
                    E-mail : 
                </td>
                <td>
                    <input type="email" id="email" name="email">
                </td>
            </tr>
            <tr>
                <td>
                    Doğum Günü : 
                </td>
                <td>
                    <?php
                        //! GÜN
                        echo "<select name='gun'>";
                        for($i=1; $i<=31; $i++)
                        {
                              echo "<option>".$i."</option>";
                        }
                        echo "</select>";
                    ?>
                </td>
            </tr>
            <tr>
                <td>
                    Doğum Ayınız :
                </td>
                <td>
                <?php
                //! AY
                        $aylar = ["Ocak","şubat","Mart","Nisan","Mayıs","Haziran","Ağustos","Eylül","Ekim" ,"Kasım","Aralık"];
                        echo "<select name='ay'>";
                        
                        foreach ($aylar as $ay)
                        {
                            echo "<option>".$ay."</option><br>";
                        }
                        
                        echo "</select>";
                    ?>
                </td>
            </tr>
            <tr>
                <td>
                    Doğum Yılınız :
                </td>
                <td>
                <?php
                        //! YIL
                        $yil= Date('Y') - 18;
                        echo "<select name='yil'>";
                        for($i = $yil; $i>=1950; $i--)
                        {
                            echo "<option>".$i."</option>";
                        }
                        echo "</select>";
                    ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                <input type="checkbox" id="kabul"> Kullanıcı Sözleşmesini Kabul Ediyorum.
                </td>
            </tr>
            <tr>
                <td>

                </td>
                <td>
                    <input type="submit" value="Kayıt Ol">
                </td>
            </tr>
        </table>
    </form>

</body>
</html>

