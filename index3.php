
<?php


$content = "<h1>Ini Halaman vvvvxxxxxxxxxxxxx</h1><p>Dadus Estudantes!</p>";
include("main.php");
if (session_status() === PHP_SESSION_NONE) {
    session_start();}
if (!isset($_SESSION['username'])) {
    header('Location: login.php');  

    exit();
}



















?>