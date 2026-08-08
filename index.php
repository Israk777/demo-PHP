<?php

echo "i am israk"."<br>";

$name = "israk";
$id = 50789;
$result = 2.92;

echo "my name is $name. my id : $id. my result : $result"."<br>";


if($result<=3.75){
    echo "not eligible for scholarship";
}
else {
    echo "eligible for scholarship";
}


for($i=0; $i<5; $i++){
    $result = $result+0.10;
    echo "cureent cgpa after loop : $result"."<br>";
}

?>