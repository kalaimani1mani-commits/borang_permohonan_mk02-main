<?php
session_start();

$message = $_SESSION['message'] ?? '';
$errors  = $_SESSION['errors'] ?? [];

$name = $_SESSION['paparan_name'] ?? '';
$ic   = $_SESSION['paparan_ic'] ?? '';
$emel = $_SESSION['paparan_emel'] ?? '';

unset(
    $_SESSION['message'],
    $_SESSION['errors'],
    $_SESSION['paparan_name'],
    $_SESSION['paparan_ic'],
    $_SESSION['paparan_emel']
);

require 'borang.view.php';