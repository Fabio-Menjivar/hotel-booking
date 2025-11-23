<?php
session_start();
unset($_SESSION['usuario_id']);
unset($_SESSION['usuario']);
session_abort();
header('Location:login.php');