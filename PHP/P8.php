<?php
$a = array(10,50,30,80,20);
$m = $a[0];

foreach($a as $value)
{
   if($value > $m)
   {
      $m = $value;
   }
}

echo "Largest number = ".$m;
?>
