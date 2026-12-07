<?php



if(session_status()==PHP_SESSION_NONE) {
    session_start();
}
echo $_SESSION["user_id"];

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}