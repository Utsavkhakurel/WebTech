
<html>
    <style>
.box {
    width: 100px;
    height: 100px;
    background-color: red;
    margin-bottom: 5px;
    margin-left: 5px;
    display:inline-block;
    justify-items: center;
    font-size: 20px;
    font-weight: bold;
    color: white;
    text-align: center;
    line-height: 100px;
}
.box:hover {
    background-color: maroon;
    transition-property: all;
    transition-duration: 0.3s;
    animation-timing-function: ease-in-out;

}

    </style>



</html>
<?php
echo "<h1>Calender</h1>";
$count=1;


for($row=0; $row<5; $row++){
    for($col=1; $col<= 6; $col++){
        echo "<div class='box'>$count</div>";;
        $count++;
    }

    echo "<br>";
}


    
    


?>
