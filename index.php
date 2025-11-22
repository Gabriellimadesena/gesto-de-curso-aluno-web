
<?php
session_start();
header('Location: ' . (isset($_SESSION['usuario']) ? '/sobre.php' : '/login.php'));
exit;
