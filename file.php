<?php


if($_FILES['fileUpload']){
    $path = $_FILES['fileUpload']['name'];
    $upload_path = "./uploads/" . $path;
}