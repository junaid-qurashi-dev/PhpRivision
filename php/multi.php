
<?php

$user = [
    [1, "Junaid", "Noida", "junaid@gmail.com"],
    [2, "Alexa", "Mumbabi", "alexa@gmail.com"],
    [3, "Sam", "Gujrat", "sam@gmail.com"]
];
echo "<table border=1>";
echo "<th>Id</th><th>Name</th><th>City</th><th>Email</th>";
for ($i = 0; $i < count($user); $i++) {
    echo "<tr>";
    for ($j = 0; $j < count($user[$i]); $j++) {
        echo "<td>";
        echo $user[$i][$j];
        echo "</td>";
    }
    echo "<tr>";
}
echo "</table>";
