<?php
// config/conexao.php

$host = "sql100.infinityfree.com";
$user = "if0_40570040";
$pass = "nT03V4lvP5hu";
$db   = "if0_40570040_db_redesocial";

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_errno) {
    die("Falha na conexão com o banco: " . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");
