<?php

$host = "localhost";
$username = "root";
$password = "";


try {
    $conn = new PDO("mysql:host=$host; dbname=college", $username,  $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connection successfully! done ";
} catch (PDOException $err) {
    echo "Connection failed " . $err->getMessage();
}
echo "<br/>";
$result = $conn->query('show tables');
while ($row = $result->fetch(PDO::FETCH_NUM)) {
    print_r($row);
}
