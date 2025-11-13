<?php
	$yil = 2014;
	$ay = 12;
	$gun = 5;
	
	
	 $buyil= date('Y'); //2024
	 $buay = date('m'); //10
	 $bugun =date('d'); //14
	
	if($buyil>=$yil) // 1.şart
	{
		$farkyil = $buyil - $yil;
	}
	
	if ($buay>$ay)
	{
		$farkay = $buay - $ay;
		// günhesabı
		if($bugun== $gun) $farkgun=0;
		else if ($bugun > $gun) $farkgun = $bugun - $gun;
		else if ($bugun < $gun)
		{
			$farkgun = 30 + ($bugun - $gun);
			$farkay--;
		}
	}
	else if($buay==$ay)
	{
		$farkay =0;
		
		// günhesabı
		if($bugun== $gun)
		{ 
			$farkgun=0;
		}
		else if ($bugun > $gun)  
		{
			$farkgun = $bugun - $gun;
		}		
		
		else if ($bugun < $gun)
		{
			$farkgun = 30 + ($bugun - $gun);
			$farkay--;
		}
	
	}
	else if($buay<$ay)
	{
		$farkyil = $buyil - $yil - 1;
		$farkay = $buay;
		// günhesabı
		if($bugun== $gun) $farkgun=0;
		else if ($bugun > $gun) $farkgun = $bugun - $gun;
		else if ($bugun < $gun)
		{
			$farkgun = 30 + ($bugun - $gun);
			$farkay--;
		}
	}
	
	echo $farkyil." ".$farkay." ".$farkgun;
	?>
	
	
	