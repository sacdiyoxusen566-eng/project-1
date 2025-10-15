<?php
$a = $_POST['a']; $b = $_POST['b']; $op = $_POST['op'];
switch($op){
  case '+': $r=$a+$b; break;
  case '-': $r=$a-$b; break;
  case '': $r=$a$b; break;
  case '/': $r=($b==0)?"Qeybinta eber lama ogola":$a/$b; break;
}
echo "$a $op $b = $r";
echo "<br><a href='index.php'>Back</a>";
?>