<?php
session_start();
session_unset();
session_destroy();

/* ALWAYS redirect after logout */
header("Location: index.php");
exit;
?>
