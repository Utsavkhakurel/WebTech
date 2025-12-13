<?php
$number = 10;
if ($number > 0) {
    echo "The number is positive.";
} elseif ($number < 0) {
    echo "The number is negative.";
} else {
    echo "The number is zero.";
}
$age = 20;
$result = ($age >= 18) ? "Adult" : "Minor";
echo $result;

$x=10;
$y=20;
$swap = function(&$x, &$y) {
    $temp = $x;
    $x = $y;
    $b = $temp;
};      
?>
<?php
$a = 10;
$b = 20;

echo "Before Swapping:<br>";
echo "a = $a<br>";
echo "b = $b<br>";


$a = $a + $b;
$b = $a - $b;
$a = $a - $b;

echo "<br>After Swapping:<br>";
echo "a = $a<br>";
echo "b = $b<br>";
?>
<?php
$numbers = array(5, 2, 8, 1, 3);

sort($numbers);

echo "Ascending Order:<br>";
foreach ($numbers as $num) {
    echo $num . " ";
}
?>
<br><br>
<?php
$numbers = array(5, 2, 8, 1, 3);

rsort($numbers);

echo "Descending Order:<br>";
foreach ($numbers as $num) {
    echo $num . " ";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>