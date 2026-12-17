<?php
    if (!defined("IN_CODE")){
        die("Not an entry point.");
    }
    $dbuser = getenv("DB_USER") ?: "booth";
    $dbpass = getenv("DB_PASSWORD") ?: "";
    $dbname = getenv("DB_NAME") ?: "store_template";
    $dbserver = getenv("DB_HOST") ?: "localhost";
?>