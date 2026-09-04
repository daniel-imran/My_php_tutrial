<?php

// variable scope

// local vars

function myFunc(){
    $price = 10;
    echo $price;
}

// myFunc();
// echo $price;

function myFuncTwo($age){
    echo $age;
}

// myFuncTwo(25);
// echo $age;

// function myFuncTwo($age){
// echo $age;
// }

// global variables

$name = 'daniel';

// function sayHello(){
//     global $name;
//     $name = 'yoshi'
//     echo "hello $name";

// }

// sayHello();
// echo $name;

function sayBye(&$name){
    $name = 'wario';
    echo "bye $name";
}

sayBye($name);
echo $name;

?>

<!DOCTYPE html>
<html>
    <head> 
        <title>PHP tutorials</title>
    </head>
    <body>


    </body>
</html>