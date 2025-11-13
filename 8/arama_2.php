<?php 

    $array= array(3,-6,4,5,-12,12,100,50);

    $lenght= count($array);

    for($dis=0; $dis<$lenght; $dis++)
    {
        for($ic=0; $ic<$lenght; $ic++)
        {
            if($array[$dis] < $array[$ic])
            {
                $gecici = $array[$dis];
                $array[$dis] = $array[$ic];
                $array[$ic] = $gecici;
            }
        }
    }

    print_r($array);


?>