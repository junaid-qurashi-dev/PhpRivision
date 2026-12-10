<form action="" method="POST">
    <input type="text" name="name" placeholder="Enter name">
    <br><br>
    <input type="text" name="course" placeholder="Enter course">
    <br><br>
    <input type="text" name="batch" placeholder="Enter batch">
    <br><br>
    <input type="text" name="city" placeholder="Enter city">
    <br><br>
    <input type="text" name="year" placeholder="Enter year">
    <br><br>
    <button>Add students</button>
</form>


<?php

if (isset($_POST['name'])) {
    $name = $_POST['name'];
    $course = $_POST['course'];
    $batch = $_POST['batch'];
    $city = $_POST['city'];
    $year = $_POST['year'];

    include('./config.php');
    $query = $conn->prepare("INSERT INTO `students` (name,course,batch,city,year) VALUES (
'$name','$course','$batch','$city','$year'
)");


    $result = $query->execute();
    print_r($result);
    if ($result) {
        echo "data insert ";
        echo "Rows added: " . $query->rowCount() . "<br>";
    } else {
        echo "Failed";
    }
}


?>