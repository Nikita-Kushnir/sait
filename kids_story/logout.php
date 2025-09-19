<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Выполняем выход пользователя
logoutUser();

// Перенаправляем на главную страницу
header('Location: index.php');
exit;
?>