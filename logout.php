<?php
include 'includes/auth.php';

// Очищаем все переменные сессии
$_SESSION = array();

// Уничтожаем сессию
session_destroy();

// Перенаправляем на главную страницу
header("Location: index.php");
exit();
?>