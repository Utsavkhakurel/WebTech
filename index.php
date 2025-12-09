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

$a=10;
$b=20;
$swap = function(&$a, &$b) {
    $temp = $a;
    $a = $b;
    $b = $temp;
};      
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