<?php
if (!isset($_SESSION['admin_id'])) {
    header("Location: " . str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) . "admin/login.php");
    header("Location: ../admin/login.php");
    exit();
}

function checkRole($allowed_roles) {
    if (!in_array($_SESSION['admin_role'], $allowed_roles)) {
        header("Location: ../admin/index.php?error=access_denied");
        exit();
    }
}
?>