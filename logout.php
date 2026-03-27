<?php
require 'config.php';

// Destroy session
session_destroy();
header('Location: index.php');
exit;
?>