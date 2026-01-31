<?php
session_start();
session_destroy();
header("Location: /SHARING-IDEAS/public/index.php");
exit;
