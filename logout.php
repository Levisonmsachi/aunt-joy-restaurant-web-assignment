<?php
session_start();
require_once __DIR__ . '/app/helpers/auth.php';
logout();
header('Location: /aunt-joy-restaurant/views/public/homepage.php', true, 302);
exit;
?>
