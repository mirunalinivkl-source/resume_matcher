<?php
/**
 * Authentication Check
 * Include this file in all protected pages
 */

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit();
}
?>
