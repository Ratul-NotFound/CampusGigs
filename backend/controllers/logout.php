<?php
session_start();
session_destroy();
header("Location: Login.html?logout=1");

exit;
?>
