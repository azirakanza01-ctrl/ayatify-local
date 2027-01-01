<?php
session_start();
session_unset();
session_destroy();

$nextPage = $_GET['next'] ?? '';
if ($nextPage === 'group-learning.php') {
    header('Location: group-learning.php');
} else {
    header('Location: login.php');
}
exit;
?>