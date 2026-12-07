<?php
$users = [
    'junaid',
    'peeter',
    'sam',
    'rahul',
    'amit',
    'priya',
    'neha',
    'rohan',
    'karan',
    'simran',
    'vikas',
    'pooja',
    'arjun',
    'deepak',
    'sneha',
    'manish',
    'ankit',
    'ritika',
    'sahil',
    'nisha',
    'aman',
    'kavita',
    'harsh',
    'divya',
    'tarun',
    'meena',
    'varun',
    'anjali',
    'rajat',
    'swati'
];






// for ($i = 0; $i < count($users); $i++) {
//     echo $users[$i];
//     echo "<br/>";
// }

foreach ($users as $user) {
    if ($user == 'simran' || $user == 'varun' || $user == 'kavita') {
        continue;
    }
    echo $user . "<br/>";

    // if ($user == 'deepak') {
    //     break;
    // }
}
