<?php

session_start();
print_r($_SESSION);


if (isset($_POST['button'])) {

    if ($_POST['button'] == 'set') {
        $val = $_POST['user'];
        setcookie('user', $val, time() + 3600);   // 1 ghanta
        $msg = "Cookie is set";
    }

    if ($_POST['button'] == 'display') {
        if (isset($_COOKIE['user'])) {
            $msg = "Cookie value: " . $_COOKIE['user'];
        } else {
            $msg = "Cookie Not Found";
        }
    }

    if ($_POST['button'] == 'delete') {
        if (isset($_COOKIE['user'])) {
            setcookie('user', '', time() - 3600);
            $msg = "Cookie deleted";
        } else {
            $msg = "Cookie Not Found";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>

<body>
    <form action="" method="post">
        <input type="text" name="user" placeholder="Enter Your Name">
        <button type="submit" value="set" name="button">Set Cookie</button>
        <button type="submit" value="display" name="button">Display Cookie</button>
        <button type="submit" value="delete" name="button">Delete Cookie</button>
    </form>

    <?php if (isset($msg)) echo "<p>$msg</p>"; ?>
</body>

</html>