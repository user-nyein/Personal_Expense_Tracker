<?php
session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $_SESSION['success_message'] =
        "Password reset successfully. Please log in.";

    header("Location: login.php");
    exit();
}

include __DIR__ . '/../layouts/header.php';

 function resetPassword()
{
    $_SESSION['success_message'] =
        "Password reset successfully. Please log in.";

    header('Location: ../views/auth/login.php');
    exit();
}
?>
