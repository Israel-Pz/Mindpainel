<?php
require_once 'includes/funcoes.php';

session_destroy();
header('Location: login.php');
exit();
?>