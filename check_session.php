<?php
// check_session.php - File untuk mengecek session
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>