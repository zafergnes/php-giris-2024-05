<?php 

    //Loops
    for ($i=0; $i < 10; $i++){
        echo "i değişkeni : $i <br>";
    }

    for ($a=10; $a > 0; $a--){
        echo "a değişkeni : $a <br>";
    }
    echo "<br><br><br>";
for ($i=0; $i < 10; $i++)   
{
    for ($ii=0; $ii < 10; $ii++) 
    {
        echo $i. " - " .$ii."<br>";
    }
}
echo "<br><br><br>";

for($a=10;$a<=0;$a--)
{
    for($b=0;$b>=10;$b++)
    {
        echo $a."*".$b."=".$a*$b;
    }
}


?>