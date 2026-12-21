<?php
session_start();

if (isset($_SESSION['idusuario'])) { // o la variable que uses
    header('Location: /escritorio');
} else {
    header('Location: /vistas/login.php');
}
exit;
?>