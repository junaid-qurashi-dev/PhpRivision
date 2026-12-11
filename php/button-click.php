<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Button</title>
</head>

<body>
    <form action="" method="post">
        <button type="submit" name="button" value="btn1">Call Function</button>
    </form>
</body>

</html>

<?php
if (isset($_POST['button'])) {
    test();
}
function test()
{
    echo "Your Btn Click & function called";
}
