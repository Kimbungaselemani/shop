<?php
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_destroy();
    redirect(SITE_URL . 'index.php');
}
?>
