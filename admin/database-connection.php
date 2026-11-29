<?php

$databaseHost = "localhost";
$databaseUsername = "root";
$databasePassword = "";
$databaseName = "boardgame_cafe";

$connection = mysqli_connect($databaseHost, $databaseUsername, $databasePassword, $databaseName);

if (!$connection) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
