<?php
session_start();

$_SESSION['nama'] = $_POST['nama'];
$_SESSION['matrik'] = $_POST['matrik'];
$_SESSION['kursus'] = $_POST['kursus'];
$_SESSION['telefon'] = $_POST['telefon'];
$_SESSION['email'] = $_POST['email'];

header("Location: papar.php");
exit();
?>