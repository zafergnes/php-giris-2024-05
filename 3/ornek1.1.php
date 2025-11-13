<?php
$secilen_menu_no = @$_GET["menu"];
$tutar=0;

if($secilen_menu_no == 1)
{$tutar=10;}

else if($secilen_menu_no == 2)
{$tutar=20;}

else if($secilen_menu_no == 3)
{$tutar=30;}

else if($secilen_menu_no == 4)
{$tutar=40;}

else{
    echo "Hatalı Giriş ";
}

echo "Ücret:".$tutar;

/*Yol 2 */
echo "<br></br>";
switch ($secilen_menu_no) {
    case '1':
        $tutar2=10;
        break;
    
        case '2':
            $tutar2=20;
            break;

            case '3':
                $tutar2=30;
                break;

                case '4':
                    $tutar2=40;
                    break;
                
            
    default:
        echo "Hatalı Giriş Yaptınız";
        break;
}

echo "2  Seçtiğiniz menünün tutarı :".$tutar2;


?>