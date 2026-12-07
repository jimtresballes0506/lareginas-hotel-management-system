<?php
// Only accounts with role 'admin' in tbl_users may open admin pages.
if (($_SESSION["role"] ?? '') !== 'admin') {
    header("Location: unauthorized.php");
    exit();
}
?>
