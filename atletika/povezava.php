<?php

$host = "localhost";
$uporabnik = "root";
$geslo = "";
$podatkovna_baza = "atletika";

$conn = new mysqli(
    $host,
    $uporabnik,
    $geslo,
    $podatkovna_baza
);

if ($conn->connect_error) {
    die("Povezava s podatkovno bazo ni uspela.");
}

$conn->set_charset("utf8mb4");

?>