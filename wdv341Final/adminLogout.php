<?php 
    session_start();
    session_unset();
    session_destroy();
    header("Location: adminLogin.php?message=You have logged out.")
?>