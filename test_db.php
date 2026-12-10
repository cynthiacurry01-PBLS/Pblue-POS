<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli("127.0.0.1", "root", "", "", 3306, null);
    $conn->set_charset("utf8mb4");

    echo "SUCCESS: Connected to MySQL!";

} catch (mysqli_sql_exception $e) {
    echo "MYSQL ERROR: " . $e->getMessage();
}

?>