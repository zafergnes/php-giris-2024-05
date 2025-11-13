<?php

    function binarySearch($arr,$target)
    {
         $left = 0;
         $right = count($arr)-1;

         while($left <= $right)
         {
            $mid=floor(($left + $right) / 2);

            //!check if the target value is found at the middle index
            // değer orta index'temi diye kontrol ediliyor
            if($arr[$mid] === $target)
                {
                    return $mid; // ! kaçıncı index oldugunu geri döndürüyoruz !
                    // return $arr[$mid] direk değeri döndürür
                }
            
            //! if the target is greater, ignore the left half
            // değer daha büyükse sol tarafı görmezden gel
            if($arr[$mid] < $target)
            {
                $left = $mid + 1 ;
            } 

            //!if the target is smaller, ignore the right half
            // değer daha küçükse sağ tarafı görmezden gel
            else
            {
                $right = $mid-1;
            }
         }
         //! target value not found in the array
        return -1; //!dizide bulunamaz ise -1 döndür
    }

//? kullanım 1

$sortedArray = [2,5,8,12,16,23,38,56,72,91];
$targetValue = 91;
$resultIndex = binarySearch($sortedArray,$targetValue);

if($resultIndex === -1)
{
    echo "Target value not found in the array"."<br>";
    echo "Hedef değer array de bulunamadı";
}
else
{
    echo "Target value found at index: $resultIndex.<br>";
    echo "Hedef değer bulundu index numarası : $resultIndex.<br>";
}

echo "<br><br>";
 
//? kullanım 2

$targetValue2 = 38;
$resultIndex = binarySearch($sortedArray,$targetValue2);

if($resultIndex === -1)
{
    echo "Target value not found in the array"."<br>";
    echo "Hedef değer array de bulunamadı";
}
else
{
    echo "Target value found at index: $resultIndex.<br>";
    echo "Hedef değer bulundu index numarası : $resultIndex.<br>";
}






?>