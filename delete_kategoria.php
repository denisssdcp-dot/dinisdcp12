<?php
require "DB/config.php";

if(isset($_GET['id_kategoria'])){

    $id_kategoria = $_GET['id_kategoria'];

    // Cek apakah ada media terkait
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM tbl_media WHERE id_kategoria=?");
    $stmt->execute([$id_kategoria]);
    $count = $stmt->fetchColumn();

    if($count > 0){
        echo "Kategori ini masih dipakai di media, tidak bisa dihapus!";
    } else {
        $stmt2 = $pdo->prepare("DELETE FROM tbl_kategoria WHERE id_kategoria=?");
        $stmt2->execute([$id_kategoria]);

        header("Location: kategoria.php?status=deleted");
        exit;
    }
}
?>
