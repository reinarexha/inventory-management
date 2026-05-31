<?php
require_once __DIR__ . '/includes/init.php';

$auth = new Auth();
$auth->logout();
redirect('index.php');
?>
