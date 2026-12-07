<?php
$s = 1234;
$r = 0;

while($s > 0)
{
   $rem = $s % 10;
   $r = ($r * 10)+$rem;
   $s = (int)($s / 10);
}

echo "Reverse Number = ".$r;
?>
