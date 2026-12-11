<?php
include("./config.php");

$students = $conn->prepare('SELECT * FROM students');

$students->execute();


echo "<table border=1>";
echo "<thead>";
echo "<th>ID</th><th>Name</th><th>Course</th><th>Batch</th><th>City</th><th>Year</th><th>Delete</th><th>Update</th>";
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
  <td>" . "<form method='post'>
  <button name='delete' value=" . $stu['id'] . "> Delete </button>
  </form>" . "</td>
   <td> <a href='./update.php?id=" . $stu['id'] . "'>Update</a></td>
    </tr>";
    echo "</tbody>";
}
echo "</table>";

if (isset($_POST['delete'])) {
    $id = $_POST['delete'];
    $students = $conn->prepare("DELETE FROM students where id ='$id'");
    $students->execute();

    if ($students->execute()) {
        echo "delete record";
    } else {
        echo "failed";
    }
}
