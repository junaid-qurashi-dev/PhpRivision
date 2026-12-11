<form action="" method="post">
    <input type="text" name="search" placeholder="Enter Name search">
    <button>click</button>
</form>

<?php
include("./config.php");
if (isset($_POST['search'])) {
    $search = $_POST['search'];
    // $student = $conn->prepare("SELECT * FROM students where name='$search'");
    $student = $conn->prepare("SELECT * FROM students where name like '%$search%'");
    $student->execute();
    $result = $student->fetchAll();
    echo "<pre>";
    // print_r($result);

    if ($result) {
        echo "<table border=1>";
        echo "<thead>";
        echo "<th>ID</th><th>Name</th><th>Course</th><th>Batch</th><th>City</th><th>Year</th><th>Delete</th><th>Update</th>";
        echo "</thead>";
        foreach ($result as $stu) {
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
    } else {
        echo "no record found";
    }
}
