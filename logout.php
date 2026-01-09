<?php
session_start();
session_destroy();
header('Location: /tienda_zapatillas/index.php');
exit();
?>
