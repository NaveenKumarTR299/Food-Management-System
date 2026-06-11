<?php
session_start();
session_destroy();
header("Location: ../food/index.php");
exit();
?>
