<?php
session_start();
require "connection.php";

$username = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";
$oneTimeCode = $_POST["oneTimecode"] ?? "";

if (empty($username)) {
    echo ("Please enter your Username");
} else if (strlen($username) > 50) {
    echo ("Username shold be <50 characters");
} else if (empty($password)) {
    echo ("Please enter your Password");
} else if (strlen($password) < 6 | strlen($password) > 20) {
    echo ("Password must be between 6 - 20 characters");
} else if (empty($oneTimeCode)) {
    echo ("Please enter your One-Time Code");
} else if (strlen($oneTimeCode) != 5) {
    echo ("One-Time Code must be 5 characters");
} else {
    $officerResultset = Database::search(
        "SELECT * FROM `teacher` WHERE `username` = ? AND `password` = ? AND `user_type` = '2'",
        "s",
        [$username, $password]
    );
    $officerRownumber = $officerResultset->num_rows;

    if ($officerRownumber == 1) {
        $officerData = $officerResultset->fetch_assoc();

        $uniqueCodeRsultset = Database::search(
            "SELECT * FROM `unique_code` WHERE `teacher_email` = ? AND `name` = ?",
            "s",
            [$officerData["email"], $oneTimeCode]
        );
        $uniqueCodeRownumber = $uniqueCodeRsultset->num_rows;

        if ($uniqueCodeRownumber == 1) {
            $uniqueCodeData = $uniqueCodeRsultset->fetch_assoc();

            $startDate = new DateTime($officerData["joined_date"]);
            $tdate = new DateTime();
            $tz = new DateTimeZone("Asia/Colombo");
            $tdate->setTimezone($tz);

            $endDate = new DateTime($tdate->format("Y-m-d H:i:s"));

            $dateDifference = $endDate->diff($startDate);

            $year = $dateDifference->format('%Y');
            $month = $dateDifference->format('%m');
            $day = $dateDifference->format('%d');
            $hour = $dateDifference->format('%H');
            $minute = $dateDifference->format('%i');
            $second = $dateDifference->format('%s');

            if ($year < 01 && $month < 01 && $day < 01 && $hour <= 14 && $minute <= 59 && $second <= 59) {
                Database::insertUpdateDelete(
                    "UPDATE `unique_code` SET `name` = '', `status` = '2' WHERE `id` = ?",
                    "s",
                    [$uniqueCodeData["id"]]
                );

                unset($officerData["password"]);
                session_regenerate_id(true);
                $_SESSION["officer"] = $officerData;
                echo ("success");
            } else {
                Database::insertUpdateDelete(
                    "UPDATE `unique_code` SET `name` = 'exp' WHERE `id` = ?",
                    "s",
                    [$uniqueCodeData["id"]]
                );
                echo ("Your one-time code has expired. Please notify an Administrator.");
            }
        } else {
            echo ("Your One-Time Code does not match");
        }
    } else {
        echo ("You are not a valid Teacher");
    }
}
