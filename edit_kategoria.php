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

$stmt = $pdo->prepare("SELECT * FROM tbl_kategoria WHERE id_kategoria = ?");
$stmt->execute([$id]);
$kat = $stmt->fetch(PDO::FETCH_ASSOC);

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
    <h3>Edita Dadus Kategoria</h3>

    <form action="update_kategoria.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id_kategoria" value="<?= $kat['id_kategoria']; ?>">

        <label>Title</label>
        <input type="text" name="nrn_kategoria" class="form-control" value="<?= $kat['nrn_kategoria']; ?>" required>
        <br>

        <label>Sub Title</label>
        <input type="text" name="obs" class="form-control" value="<?= $kat['obs']; ?>" required>
        <br>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="kategoria.php" class="btn btn-secondary">Kansela</a>
    </form>
</div>

</body>
</html>
