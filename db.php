<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=tp-cyber-page-login;charset=utf8mb4",
    "root",
    ""
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);