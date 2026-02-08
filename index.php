<?php
include "main.php";
require "DB/config.php";
$total_media = $pdo->query("SELECT COUNT(*) FROM tbl_media")->fetchColumn();
$total_kategoria = $pdo->query("SELECT COUNT(*) FROM tbl_kategoria")->fetchColumn();

if (session_status() === PHP_SESSION_NONE) {
    session_start();}
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
?>

<h2>DINIS DA COSTA PINTO </h2>
    </div>
</div>



  

</body>
</html>

