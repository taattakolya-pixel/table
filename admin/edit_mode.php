<?php
session_start();

if (isset($_SESSION['edit_mode']) && $_SESSION['edit_mode']) {
    $_SESSION['edit_mode'] = false;
} else {
    $_SESSION['edit_mode'] = true;
}

header('Location: ../index.php');
exit;
?>