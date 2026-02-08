<?php
require "DB/config.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hetan dadus foto antes hamoos
    $stmt = $pdo->prepare("SELECT foto FROM tbl_media WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($data) {
        $foto = $data['foto'];
        $path = "imagen/" . $foto;

        // Hamoos file foto se iha
        if (file_exists($path)) {
            unlink($path);
        }

        // Hamoos dadus husi DB
        $delete = $pdo->prepare("DELETE FROM tbl_media WHERE id = :id ");
        $delete->execute([':id' => $id]);
    }
}

header("Location: index1.php?status=deleted");
exit();
?>
