<?php
require_once 'includes/functions.php';
header('Location: ' . (is_logged_in() ? 'jobs.php' : 'login.php'));
exit;
