<?php
// Protect pages that create, edit or delete records.
require __DIR__ . '/session_config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
