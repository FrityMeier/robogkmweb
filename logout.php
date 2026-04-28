<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/config.php';
logout();
header('Location: ' . APP_URL . '/login.php');
exit;
