<?php
$serverName = "YOUR_AZURE_SQL_SERVER.database.windows.net";
$connectionOptions = array(
    "Database" => "YOUR_DATABASE_NAME",
    "Uid" => "YOUR_DB_USERNAME",
    "PWD" => "YOUR_DB_PASSWORD"
);

$conn = sqlsrv_connect($serverName, $connectionOptions);
if (!$conn) {
    die(print_r(sqlsrv_errors(), true));
}
?>
