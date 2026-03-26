<?php
require_once __DIR__ . '/../config/session.php';
session_destroy();
setcookie(session_name(), '', time() - 3600, '/');
header('Location: /index.php');
exit;
