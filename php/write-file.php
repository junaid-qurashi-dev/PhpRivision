<?php

// $fileName = "uploads/junaid.txt";
// $content = "This is Junaid a web developer you loking for a high salary job from jaipur you can see ho to aap zara hmme bataye aapki bhut mehrabani hogi aapka apna junaid file for";
// $file = fopen($fileName, "w") or die("unable to create file");
// fwrite($file, $content);
// fclose($file);
// echo "Your file created successfully!";


if (isset($_POST['filename'])) {
    $fileName = "uploads/" . $_POST['filename'];
    $content = $_POST['content'];
    $file = fopen($fileName, "w") or die('unable to create file');
    fwrite($file, $content);
    fclose($file);
    echo "Your file created successfully! ";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="" method="post">
        <input type="text" name="filename" placeholder="enter file name" id="">
        <br><br>
        <textarea name="content" placeholder="Enter your file content"></textarea>
        <br><br>
        <button type="submit">Create File</button>
    </form>
</body>

</html>