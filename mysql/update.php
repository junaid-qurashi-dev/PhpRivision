<?php

include("./config.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $getstudent = $conn->prepare("SELECT * FROM students where id='$id'");

    $getstudent->execute();
    $student = $getstudent->fetchAll();
    echo "<pre>";
    // print_r($student[0]);

    $name = $student[0][1];
    $course = $student[0][2];
    $batch = $student[0][3];
    $city = $student[0][4];
    $year = $student[0][5];
}
?>
<form action="" method="post">
    <input type="text" name="name" value="<?php echo $name ?>">
    <br><br>
    <input type="text" name="course" value="<?php echo $course ?>">
    <br><br>
    <input type="text" name="batch" value="<?php echo $batch ?>">
    <br><br>
    <input type="text" name="city" value="<?php echo $city ?>">
    <br><br>
    <input type="text" name="year" value="<?php echo $year ?>">
    <br><br>
    <button value="<?php echo $id ?>" name="update">Update Now</button>
</form>

<?php

// $updateStudent = $conn->prepare('UPDATE students SET year = "1st year" where id = "10"');
// echo $updateStudent->execute();

if (isset($_POST['update'])) {
    $id =  $_POST['update'];
    $name =  $_POST['name'];
    $course =  $_POST['course'];
    $batch =  $_POST['batch'];
    $city =  $_POST['city'];
    $year =  $_POST['year'];
    $updateStudent = $conn->prepare("UPDATE students SET name='$name', course='$course', batch='$batch', city='$city', year='$year' where id = '$id'");


    // query ko print krwa k dekha shi kaam kr rhi h ya nhi 
    // echo "UPDATE students SET name='$name', course='$course', batch='$batch', city='$city', year='$year' where id = '$id'";



    if ($updateStudent->execute()) {
        header('location:delete-edit.php');
    } else {
        echo "update failed";
    }
}
