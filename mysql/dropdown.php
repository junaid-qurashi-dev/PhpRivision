<?php
include('./config.php');
$getStudents = $conn->prepare('SELECT  id, name FROM students');
$getStudents->execute();
$studentdata = $getStudents->fetchAll();

// print_r($studentdata);

echo "<select>";

echo "<option>Select Name</option>";
foreach ($studentdata as $item) {
    echo "<option value=" . $item['id'] . ">" . $item['name'] . "</option>";
}
echo "</select>";
