<?php
session_start();
if (isset($_GET['id']) && isset($_SESSION['panier'][$_GET['id']])) {
    unset($_SESSION['panier'][$_GET['id']]);
}
header('Location: panier.php');
exit;
?>