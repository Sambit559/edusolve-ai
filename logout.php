<?php
/**
 * EduSolve AI - Logout Handler
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

// Logout user
logoutUser();

// Redirect to home page
redirect(APP_URL . '/public/index.php');
