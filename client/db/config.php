<?php
// config.php

$db_host = "localhost";
$db_username = "root";
$db_password = "";
$db_name = "regina_db";

$crud = new ProductCRUD($db_host, $db_username, $db_password, $db_name);

?>