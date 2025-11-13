<?php

    $array = array(3,5,-9,6,9);

    print_r($array);
    echo "<br>";
     $lenght = count($array);

    for($outer = 0; $outer < $lenght ; $outer++)
    {
        for($inner = 0; $inner < $lenght; $inner++)
        {
            if($array[$outer] < $array[$inner])
            {
                $tpm = $array[$outer];
                $array[$outer] = $array[$inner];
                $array[$inner] = $tpm;
            }
        }
    }
    print_r($array);




?>