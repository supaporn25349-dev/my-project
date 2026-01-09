<?php
session_start();
unset($_SESSION['cart']);
header("Location: index.php?table=" . $_SESSION['table_number']);
exit();
?>