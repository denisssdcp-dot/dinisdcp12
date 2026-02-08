<?php
$content = "<h1>Form Input Dadus Kategoria</h1><p>Dadus Kategoria!</p>";
include "main.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();}
 
if ( !isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
      }
      require "DB/config.php";
      $stmt = $pdo -> query("SELECT * FROM tbl_kategoria");
      $katia = $stmt -> fetchALL (PDO ::FETCH_ASSOC);
      $index = $katia
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/dist/css/bootstrap.min.css.map">
  <link rel="stylesheet" href="assets/dist/css/bootstrap.rtl.min.css">
  <link rel="stylesheet" href="assets/dist/css/bootstrap.rtl.min.css.map">
</head>
<style>
    <style>
  .table tbody tr:hover {
    background: #f4f5f5ff;
}
.table img {
    object-fit: cover;
}
table {
    font-family: "Segoe UI", Arial, sans-serif;
    font-size: 13px;   /* kecil dan rapi */
}

.table th {
    font-weight: 600;
    color: #fdfbfbff;
    font-size: 13px;
}

.table td {
    font-size: 12.5px;
    color: #161010ff;
    vertical-align: middle;
}

.btn.btn-sm i {
    font-size: 14px;  /* icon lebih kecil */
}

.btn.btn-sm span {
    font-size: 12px;  /* teks kecil */
}
.table thead th {
    background-color: #070b0fff;  /* biru muda merona */
    color: #f3f6faff;             /* teks biru lebih gelap */
    font-weight: 600;
    font-size: 13px;
    border-bottom: 2px solid #cfe2ff; /* sedikit garis bawah */
    text-align: center;
}

.table thead th:first-child {
    border-top-left-radius: 8px;
}

.table thead th:last-child {
    border-top-right-radius: 8px;
}


</style>
</style>
<body>
    <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Form Kategoria</h5>
    <a href="aumenta_kategoria.php" type="submit" class="btn btn-success btn-sm d-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i>
        <span>Aumenta Dadus</span>
    </a>
</div>
<?php
if(isset($_GET['status'])){
    $status = $_GET['status'];

   
}
?>
    <table class="table table-striped">
      <thead>
        <tr>
          <th>No</th>
          <th>Kategoria</th>
          <th>Observasaun</th>
          <th>Aksaun</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $no=1;
        foreach ($index as $kat): ?>
        <tr>
          <td><?= $no++; ?></td>
          <td ><?= $kat ['nrn_kategoria']; ?></td>
          <td ><?= $kat ['obs']; ?></td>
           <td>
              <div class="d-flex justify-content-center gap-2">
            <a href="edit_kategoria.php?id=<?= $kat ['id_kategoria']; ?>" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-pencil">Renova</i></a>
            <a href="delete_kategoria.php?id_kategoria=<?= $kat ['id_kategoria']; ?>" class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Hamos dadus ida ne’e?')">
                    <i class="bi bi-trash">Hamos</i></a>
        </div>
          </td>
        </tr>
      </tbody>
      <?php endforeach; ?>

    </table>
    
</body>
</html>