<?php
session_start();
session_destroy(); // Limpa todas as informações da sessão
header("Location: login.php"); // Manda de volta para a tela de login
exit();
?>