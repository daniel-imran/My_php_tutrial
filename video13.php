<?php

// funtions

function sayHello($name = 'daniel', $time = 'morning'){
    echo "good $time $name";
}

//sayHello('mario');
sayHello('daniel', 'night');

function formatProduct($product){
    //echo "{$product['name']} costs £{$product['price']} to buy <br />";
    return "{$product['name']} costs £{$product['price']} to buy <br />";
}

// $formatted = formatProduct(['name'=>'gold star', 'price'=> 20]);
// echo $formatted;

?>

<!DOCTYPE html>
<html>
    <head> 
        <title>PHP tutorials</title>
    </head>
    <body>


    </body>
</html>