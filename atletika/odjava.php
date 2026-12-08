<?php

session_start();

$_SESSION = [];

session_destroy();

header("Location: prijava.php");
exit;

?>