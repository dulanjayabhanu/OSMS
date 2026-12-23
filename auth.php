<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$endpointPolicy = [
    // public
    "officerSigninProcess.php"               => "public",
    "studentSigninProcess.php"               => "public",
    "teacherSigninProcess.php"               => "public",
    "officerFirstSigninProcess.php"          => "public",
    "studentFirstSigninProcess.php"          => "public",
    "teacherFirstSigninProcess.php"          => "public",
    "adminVerificationProcess.php"           => "public",
    "verifyProcess.php"                      => "public",
    "officerVerificationCodeSendProcess.php" => "public",
    "studentVerificationCodeSendProcess.php" => "public",
    "teacherVerificationCodeSendProcess.php" => "public",
    "officerChangePasswordProcess.php"       => "public",
    "studentChangePasswordProcess.php"       => "public",
    "teacherChangePasswordProcess.php"       => "public",
    
    // admin
    "searchStudentProcess.php"               => ["adminUser"],
    "loadTeachersProcess.php"                => ["adminUser"],
    "loadOfficersProcess.php"                => ["adminUser"],
    "teacherSearchProcess.php"               => ["adminUser"],
    "officerSearchProcess.php"               => ["adminUser"],
    "blockTeacherProcess.php"                => ["adminUser"],
    "blockOfficerProcess.php"                => ["adminUser"],
    "viewTeacherDetailProcess.php"           => ["adminUser"],
    "viewOfficerDetailProcess.php"           => ["adminUser"],
    "sendTeacherInvitationProcess.php"       => ["adminUser"],
    "sendOfficerInvitationProcess.php"       => ["adminUser"],
    "upgradeClassProcess.php"                => ["adminUser"],
    "updateProfileProcess.php"               => ["adminUser"],
    "searchMarksProcess.php"                 => ["adminUser"],
    "loadVerifyNewTeacherProcess.php"        => ["adminUser"],
    "verifyNewOfficerProcess.php"            => ["adminUser"],
    "verifyNewTeacherProcess.php"            => ["adminUser"],
    "loadVerifyNewOfficerProcess.php"        => ["adminUser"],
    
    // admin and academic officer
    "loadAllStudentsProcess.php"             => ["adminUser", "officer"],
    
    // academic officer
    "sendStudentInvitationProcess.php"       => ["officer"],
    "releaseMarksProcess.php"                => ["officer"],
    "loadSummaryStudentsProcess.php"         => ["officer"],
    "updateOfficerProfileProcess.php"        => ["officer"],
    "loadVerifyNewStudentProcess.php"        => ["officer"],
    "verifyNewStudentProcess.php"            => ["officer"],
    
    // teacher
    "submitMarksProcess.php"                 => ["teacher"],
    "sendMarksProcess.php"                   => ["teacher"],
    "loadClassAndSubjectProcess.php"         => ["teacher"],
    "removeClassAndSubjectProcess.php"       => ["teacher"],
    "updateTeacherProfileProcess.php"        => ["teacher"],
    "loadCheckMarksProcess.php"              => ["teacher"],
    
    // teacher and student
    "assignmentLoadProcess.php"              => ["teacher", "student"],
    "lessonLoadProcess.php"                  => ["teacher", "student"],
    "loadLessonModalProcess.php"             => ["teacher", "student"],
    
    // student
    "uploadAnswerProcess.php"                => ["student"],
    "updateStudentProfileProcess.php"        => ["student"],
    "payNowProcess.php"                      => ["student"],
    "saveInvoiceProcess.php"                 => ["student"],
    "saveAddNewCardProcess.php"              => ["student"],
    "timeCounterProcess.php"                 => ["student"],
];

$endpoint = basename($_SERVER["SCRIPT_NAME"]);
$allowed = $endpointPolicy[$endpoint] ?? null;

if ($allowed !== "public") {
    $ok = false;

    if (is_array($allowed)) {
        foreach ($allowed as $role) {
            if (isset($_SESSION[$role])) {
                $ok = true;
                break;
            }
        }
    }

    if (!$ok) {
        error_log("Access denied to " . $endpoint);
        http_response_code(empty($_SESSION) ? 401 : 403);
        exit("Access denied"); 
    }
}

?>