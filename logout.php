<?php
session_start();

// If admin is logged in
if (isset($_SESSION['admin_logged_in'])) {
    session_unset();
    session_destroy();
    echo "<script>
        alert('Admin logged out successfully.');
        window.location.href = 'home.html';
    </script>";
    exit();
}

// If user is logged in
if (isset($_SESSION['user_logged_in'])) {
    session_unset();
    session_destroy();
    echo "<script>
        alert('You have been logged out successfully.');
        window.location.href = 'login.html';
    </script>";
    exit();
}

// If no session exists
session_unset();
session_destroy();
header("Location: home.html");
exit();
?>
