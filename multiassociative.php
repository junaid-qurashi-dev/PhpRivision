<?php
$users = [
    ['name' => 'Junaid', 'city' => 'Gurganv', 'email' => 'junaid@gmail,com'],
    ['name' => 'Sam',  'city' =>  'Gujrat',  'email' => 'sam@gmail,com'],
    ['name' => 'Alexa',   'city' => 'Mumabi', 'email' => 'alexa@gmail,com'],
    ['name' => 'Peeter',  'city' =>  'Delhi', 'email' => 'peeter@gmail,com'],
];


echo "<table border=1>";
echo "<th>Name</th><th>City</th><th>Email</th>";
foreach ($users as $user) {
    echo "<tr>";
    foreach ($user as  $key => $item) {
        echo "<td>";
        echo "$key is  $item";
        echo "</td>";
    }
    echo "<tr>";
    echo "<br/>" . "<br/>";
}
