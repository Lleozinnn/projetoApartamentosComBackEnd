<?php
require_once "../PHP/sessao.php";

$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;
