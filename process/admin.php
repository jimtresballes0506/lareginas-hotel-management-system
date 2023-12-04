<?php
if ($_SESSION["user_id"] !== "-1") {
    // Redirect to a different page or show an error message
    header("Location: unauthorized.php");
    exit();
}
?>