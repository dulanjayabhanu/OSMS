<?php
session_start();
require "connection.php";

if(isset($_SESSION["teacher"])){
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $mobile = $_POST["mobile"];

    if(isset($_FILES["image"])){
        $image = $_FILES["image"];
        $allowedImageExtentions = array("image/jpeg", "image/jpg", "image/png", "image/svg+xml");
        $fileExtention = $image["type"];

        if(in_array($fileExtention, $allowedImageExtentions)){
            $newFileExtention;
            if($fileExtention == "image/jpeg"){
                $newFileExtention = ".jpeg";
            }else if($fileExtention == "image/jpg"){
                $newFileExtention = ".jpg";
            }else if($fileExtention == "image/png"){
                $newFileExtention = ".png";
            }else if($fileExtention == "image/svg+xml"){
                $newFileExtention = ".svg";
            }

            $filename = "resources/images/profile_image/".$_SESSION["teacher"]["first_name"]."_".uniqid().$newFileExtention;
            move_uploaded_file($image["tmp_name"], $filename);

            $imageResultset = Database::search(
                "SELECT * FROM `teacher_profile_image` WHERE `teacher_email`=?",
                "s",
                [$_SESSION["teacher"]["email"]]
            );
            $imageRownumber = $imageResultset->num_rows;

            if($imageRownumber == 1){
                Database::insertUpdateDelete(
                    "UPDATE `teacher_profile_image` SET `path`=? WHERE `teacher_email`=?",
                    "s",
                    [$filename, $_SESSION["teacher"]["email"]]
                );
            }else{
                Database::insertUpdateDelete(
                    "INSERT INTO `teacher_profile_image` (`path`,`teacher_email`) VALUES (?,?)",
                    "s",
                    [$filename, $_SESSION["teacher"]["email"]]
                );
            }

        }else{
            echo("Please Select a valied image");
        }
    }

    Database::insertUpdateDelete(
        "UPDATE `teacher` SET `first_name`=?,`last_name`=?,`mobile`=? WHERE `email`=?",
        "s",
        [$fname, $lname, $mobile, $_SESSION["teacher"]["email"]]
    );
    echo("profile updated");
}else{
    header("Location:teacherDashboard.php");
}
