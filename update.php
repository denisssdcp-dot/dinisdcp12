<?php
require "DB/config.php";

if (isset($_POST['id'])) {

    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $sub = $_POST['sub'];
    $desc = $_POST['desc'];
    
    // Foto foun
    $fotoBaru = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    if ($fotoBaru != "") {
        // Hetan foto tuan
        $stmt = $pdo->prepare("SELECT foto FROM tbl_media WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        // Hamoos foto tuan
        if ($data && file_exists("imagen/" . $data['foto'])) {
            unlink("imagen/" . $data['foto']);
        }

        // Upload foto foun
        move_uploaded_file($tmp, "imagen/" . $fotoBaru);

        // Update ho foto
        $sql = "UPDATE tbl_media SET title=:title, sub_title=:sub, `desc`=:desc, foto=:foto WHERE id=:id";
        $stmt2 = $pdo->prepare($sql);
        $stmt2->execute([
            ':title' => $titulo,
            ':sub' => $sub,
            ':desc' => $desc,
            ':foto' => $fotoBaru,
            ':id' => $id
        ]);
    } else {
        // Update lai ho la muda foto
        $sql = "UPDATE tbl_media SET title=:title, sub_title=:sub, `desc`=:desc WHERE id=:id";
        $stmt2 = $pdo->prepare($sql);
        $stmt2->execute([
            ':title' => $titulo,
            ':sub' => $sub,
            ':desc' => $desc,
            ':id' => $id
        ]);
    }

    header("Location: index1.php?status=success_update");
    exit();
}
?>
