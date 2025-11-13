<?php 

    $a=0;
    do{
        $a++;
        echo "$a <br>";
        
    }while($a<2);

    while($a==2)
    {
        echo "sadas";
        break;
    }
    echo "<br>";

    for($a=1; $a<10; $a++)
    {
        if($a % 2 == 0 )
        {
            echo $a."<br>";
        }
    }
    echo "<br>";

    for($a=1; $a<10; $a++)
    {

        if($a!=6)
        {
            echo "$a";
        }
        else{
            break;
        }
    }

    echo "<br>";
    echo "<br>";
    echo "<br>";

    for($a=1; $a<=100; $a++)
    {
        if($a % 3 == 0 && $a % 5 == 0)
        {
            echo $a."<br>";
            if($a == 75)
            {
                break;
            }
        }
    }

    
?>