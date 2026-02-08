<?php
$content = "<h1>Form Input Dadus Estudantes</h1><p>Dadus Estudantes!</p>";
include "main.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();}
 
if ( !isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
      }
      require "DB/config.php";
      
     $sql = "SELECT m.id,m.title,m.sub_title, m.foto, m.`desc`, k.nrn_kategoria FROM tbl_media m
        INNER JOIN tbl_kategoria k
            ON m.id_kategoria = k.id_kategoria
        ORDER BY m.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$media = $stmt->fetchAll(PDO::FETCH_ASSOC);
$index = $media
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
  .table tbody tr:hover {
    background: #f1f3f5;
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
    color: #444;
    font-size: 13px;
}

.table td {
    font-size: 12.5px;
    color: #555;
    vertical-align: middle;
}

.btn.btn-sm i {
    font-size: 14px;  /* icon lebih kecil */
}

.btn.btn-sm span {
    font-size: 12px;  /* teks kecil */
}
.table thead th {
    background-color: #01080eff;  /* biru muda merona */
    color: #f1f2f3ff;             /* teks biru lebih gelap */
    font-weight: 600;
    font-size: 13px;
    border-bottom: 2px solid #e2e4e7ff; /* sedikit garis bawah */
    text-align: center;
}

.table thead th:first-child {
    border-top-left-radius: 8px;
}

.table thead th:last-child {
    border-top-right-radius: 8px;
}


</style>
<body>
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Form Media</h5>
    <a href="aumenta.php" type="submit" class="btn btn-success btn-sm d-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i>
        <span>Aumenta Dadus</span>
    </a>
</div>
<?php
if(isset($_GET['status'])){
    $status = $_GET['status'];

   
    
}
?>

<table class="table table-hover align-middle">
    <thead class="table-light">
      <thead>
        <tr>
          <th>No</th>
          <th>Titulo</th>
          <th>Sub titulo</th>
          <th>Kategoria</th>
          <th>Foto</th>
          <th>Descrisaun</th>
          <th>Aksaun</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $no=1;
        foreach($index as $med): ?>
        <tr>
          <td><?= $no++; ?></td>
          <td ><?= $med ['title']; ?></td>
          <td ><?= $med ['sub_title']; ?></td>
          <td ><span class="badge bg-primary"><?= $med ['nrn_kategoria']; ?></span></td>
          <td ><img src="imagen/<?= $med ['foto']; ?>" class="rounded-circle" width="45" height="45"></td>
          <td ><?= $med ['desc']; ?></td>
          <td >
              <div class="d-flex justify-content-center gap-2">
            <a href="edit.php?id=<?= $med ['id']; ?>" class="btn btn-sm btn-outline-primary">
                    Renova</a>
            <a href="delete.php?id=<?= $med ['id']; ?>" class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Hamos dadus ida ne’e?')">
                    hamos</a>
        </div>
          </td>
        </tr>
      </tbody>
      <?php endforeach; ?>

    </table>
    
</body>
</html>