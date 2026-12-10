<?php
session_start();
require "connection.php";

if (isset($_SESSION["teacher"])) {
    $subject = $_POST["subject"];
    $class = $_POST["class"];
    $deadline = $_POST["deadline"];
    $type = $_POST["type"];

    if ($subject == 0) {
        echo ("Please select subject");
    } else if ($class == 0) {
        echo ("Please select class");
    } else if (empty($deadline)) {
        echo ("Please enter assignment deadline");
    } else {
        if (isset($_FILES["doc"])) {
            $doc = $_FILES["doc"];
            $allowedFileExtentions = array("application/vnd.openxmlformats-officedocument.wordprocessingml.document", "application/pdf", "text/plain");
            $fileExtention = $doc["type"];

            if (in_array($fileExtention, $allowedFileExtentions)) {
                $newFileExtention;
                if ($fileExtention == "application/vnd.openxmlformats-officedocument.wordprocessingml.document") {
                    $newFileExtention = ".docx";
                } else if ($fileExtention == "application/pdf") {
                    $newFileExtention = ".pdf";
                } else if ($fileExtention == "text/plain") {
                    $newFileExtention = ".txt";
                }

                $classResultset = Database::search(
                    "SELECT * FROM `grade` WHERE `id`=?",
                    "s",
                    [$class]
                );
                $classData = $classResultset->fetch_assoc();

                $subjectResultset = Database::search(
                    "SELECT * FROM `subject` WHERE `id`=?",
                    "s",
                    [$subject]
                );
                $subjectData = $subjectResultset->fetch_assoc();

                $teacherHasSubjectResultset = Database::search(
                    "SELECT * FROM `teacher_has_subject` WHERE `subject_id`=? AND `grade_id`=? AND `teacher_email`=?",
                    "s",
                    [$subject, $class, $_SESSION["teacher"]["email"]]
                );
                $teacherHasSubjectData = $teacherHasSubjectResultset->fetch_assoc();

                $classRoomResultset = Database::search(
                    "SELECT * FROM `classroom` WHERE `grade_id`=? AND `teacher_email`=?",
                    "s",
                    [$class, $_SESSION["teacher"]["email"]]
                );
                $classRoomData = $classRoomResultset->fetch_assoc();

                $assignmentResultset = Database::search(
                    "SELECT * FROM `assignment` WHERE `classroom_id`=? AND `teacher_has_subject_id`=? AND `type`='1'",
                    "s",
                    [$classRoomData["id"], $teacherHasSubjectData["id"]]
                );
                $assignmentData = $assignmentResultset->fetch_assoc();

                $tdate = new DateTime();
                $tz = new DateTimeZone("Asia/Colombo");
                $tdate->setTimezone($tz);
                $currentDate = $tdate->format("Y-m-d H:i:s");

                function generateUniqId($startNum, $idLenght) {
                    $uniqId = uniqid();
                    $newUniqId = substr($uniqId, intval($startNum), intval($idLenght));
                    return $newUniqId;
                }
                $assUniqId = generateUniqId(5, 4);

                $filename = "resources/assignments/" . date("Y") . "_" . $classData["name"] . "_" . $subjectData["name"] . "_Assignment" . $assUniqId . $newFileExtention;
                move_uploaded_file($doc["tmp_name"], $filename);

                Database::insertUpdateDelete(
                    "INSERT INTO `assignment` (`name`,`deadline`,`classroom_id`,`teacher_has_subject_id`,`type`) VALUES (?,?,?,?,'1')",
                    "s",
                    [$filename, $currentDate, $classRoomData["id"], $teacherHasSubjectData["id"]]
                );
                echo ("Assignment Uploaded");
            } else {
                echo ("Unsupported File Type");
            }
        } else {
            echo ("Something Went Wrong");
        }
    }
} else {
    echo ("Something Went Wrong");
}
