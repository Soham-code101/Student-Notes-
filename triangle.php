<?php
$rows=4;
$num=1;
echo "<pre>"; 
for ($i=1;$i<=$rows;$i++) {
for ($j=1;$j<=$i;$j++) {
echo $num . " ";
$num++;
}
echo "\n";
}
echo "</pre>";
?>
