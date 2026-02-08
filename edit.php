<?php
$content = "<h1>Form Input Dadus Estudantes</h1><p>Dadus Estudantes!</p>";
include "main.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();}

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
      }
require "DB/config.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM tbl_media WHERE id = ?");
$stmt->execute([$id]);
$med = $stmt->fetch(PDO::FETCH_ASSOC);

// Ambil data kategori
$stmt2 = $pdo->query("SELECT * FROM tbl_kategoria ORDER BY nrn_kategoria ASC");
$media = $stmt2->fetchAll(PDO::FETCH_ASSOC);
if (!$med) {
    echo "Data la existe!";
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Media</title>
    <link rel="stylesheet" href="assets/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h3>Edita Dadus Media</h3>

    <form action="update.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $med['id']; ?>">

        <label>Title</label>
        <input type="text" name="titulo" class="form-control" value="<?= $med['title']; ?>" required>
        <br>

        <label>Sub Title</label>
        <input type="text" name="sub" class="form-control" value="<?= $med['sub_title']; ?>" required>
        <br>

        <label>Kategoria</label>
        <select name="id_kategoria" class="form-control" required>
    <option value="<?= $med['id_kategoria']; ?>">-- Pilih Kategoria --</option>
    <?php foreach($media as $k){ ?>
        <option value="<?php echo $k['id_kategoria']; ?>"
            <?=$med['id_kategoria'] ==$k['id_kategoria'] ? 'selected' : ''; ?>>
            <?php echo $k['nrn_kategoria']; ?>
        </option>
    <?php } ?>
</select>
        <label>Deskrisaun</label>
        <textarea name="desc" class="form-control" required><?= $med['desc']; ?></textarea>
        <br>

        <label>Foto Atual</label><br>
        <img src="imagen/<?= $med['foto']; ?>" height="120">
        <br><br>

        <label>Muda Foto (opsional)</label>
        <input type="file" name="foto" class="form-control">
        <br>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index1.php" class="btn btn-secondary">Kansela</a>
    </form>
</div>

</body>
</html>
