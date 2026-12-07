<?php

// $x = 20;
// if ($x == 20) {
//     goto jump;
// }

// $name = "Junaid<br/>";
// $a = "Junaid<br/>";
// $b = "Junaid<br/>";
// $c = "Junaid<br/>";
// $d = "Junaid<br/>";
// $e = "Junaid<br/>";
// $f = "Junaid<br/>";
// $g = "Junaid<br/>";

// echo $name . "<br/>";
// echo $a . "<br/>";
// echo $b . "<br/>";
// echo $c . "<br/>";
// echo $d . "<br/>";
// echo $e . "<br/>";
// jump:
// echo "pura niche aa gye";

// for loop ka use goto statment pr 
// for ($i = 1; $i <= 20; $i++) {
//     echo $i . "<br/>";
//     if ($i == 8) {
//         goto outLoop;
//     }
// }

// While loop pr try
// $num = 20;
// while ($num >= 0) {
//     echo $num . "<br/>";
//     $num--;
//     if ($num == 9) {
//         goto outLoop;
//     }
// }

$num = 1;
do {
    echo $num++ . "<br/>";
    if ($num == 8) {
        goto outLoop;
    }
} while ($num <= 18);


outLoop:
echo "Loop is break";
