<?php
include('./config.php');

$getStudents = $conn->prepare("SELECT * FROM students");
$getStudents->execute();
$students = $getStudents->fetchAll();
echo "<pre>";
// print_r($students);
// return $students;

echo "<table border=1>";
echo "<thead>";
echo "<th>ID</th><th>Name</th><th>Course</th><th>Batch</th><th>City</th><th>Year</th>";
echo "</thead>";
foreach ($students as $stu) {
    echo "<tbody>";

    echo "<tr>
  <td>" . $stu['id'] . "</td>
  <td>" . $stu['name'] . "</td>
  <td>" . $stu['course'] . "</td>
  <td>" . $stu['batch'] . "</td>
  <td>" . $stu['city'] . "</td>
  <td>" . $stu['year'] . "</td>
    </tr>";
    echo "</tbody>";
}
echo "</table>";
