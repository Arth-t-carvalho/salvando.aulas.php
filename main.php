<?php
$a=1;
$b=2;
$c=3;
if($a>$b)
{
    echo"$a>$b";
    echo"<br>";

}
      else
{
     echo"$b>$a";
     echo"<br>";

}

echo"do .. while";
$c=0;
do
{

echo"numero:".++$c." ";
echo"<br>";

}
while($c<10);

?>