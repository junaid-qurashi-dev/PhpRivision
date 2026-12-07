<?php

$name = "Junaid"; /// Global Variable

// function getName()
// {
//     $name = "Alexa"; // Local Variable
//     // echo $name;
//     global $name;
//     echo $name;
// }
// echo $name;
// echo "<br/>";
// getName();


// Nasted function and variables 

$name = "Junaid";

function test()
{
    $name = "Sam" . "<br/>";
    echo $name;

    function innrtest()
    {
        $name = "Peeter";
        // echo $name;
        global $name;
        echo $name;
    }
    innrtest();
}

test();
echo "<br/>";


echo $name;
