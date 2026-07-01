<?php

session_start();

session_destroy();

header("Location: app/Views/auth/login.php");
exit;