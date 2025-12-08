<?php
// app/controllers/logout.php

session_start();
session_destroy();

// Redireciona pelo roteador (public/index.php)
header('Location: /public/?page=login');
exit;
