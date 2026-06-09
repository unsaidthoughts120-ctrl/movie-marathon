<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "profile"
);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>