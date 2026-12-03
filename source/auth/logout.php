<?php

require_once __DIR__ . '/session.php';

$_SESSION = [];

unset($_SESSION['ultimo_acesso']);

setcookie(session_name(), '', time() - 3600, '/');

session_destroy();
header('Location: ../../public/login.php');
exit;
