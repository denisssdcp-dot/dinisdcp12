<?php

$content = "<h1>Formulariu Aumenta Dadus</h1><p>Dadus foun ba Estudantes!</p>";
include "main.php";
require "DB/config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();}

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
 $stmt = $pdo->query("SELECT * FROM tbl_kategoria ORDER BY nrn_kategoria ASC");
$kategoria = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aumenta Dadus</title>
    <link rel="stylesheet" href="assets/dist/css/bootstrap.min.css">
    </head>
<body>
    <div class="container mt-5">
        <h2>Aumenta Dadus Foun</h2>
        
        <form action="prosesu_input.php" method="POST" enctype="multipart/form-data">
            
           <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" name="title" id="title" name= "title" class="form-control form-control-sm" placeholder="Input Titulu Media" required>
    </div>
            <div class="mb-3">
                <label for="sub_title" class="form-label">Sub-titulo</label>
                <input type="text" class="form-control" id="sub_title" name="sub_title" required>
            </div>
            <div>
                <div class="mb-3">
                    <label for="sub_kategoria" class="form-label">Kategoria</label>
                    <select class="form-control" id="id_kategoria" name="id_kategoria" required>
        <option value="">-- Hili Kategoria --</option>
        <?php foreach($kategoria as $k){ ?>
            <option value="<?php echo $k['id_kategoria']; ?>">
                <?php echo $k['nrn_kategoria']; ?>
            </option>
        <?php } ?>
    </select>

                </div>
            </div>
            
            <div class="mb-3">
                <label for="foto" class="form-label">Foto</label>
                <input type="file" class="form-control" id="foto" name="foto" required>
            </div>
            
            <div class="mb-3">
                <label for="desc" class="form-label">Deskrisaun</label>
                <textarea class="form-control" id="desc" name="desc" rows="3" required></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary" name="submit">Submete Dadus</button>
            <a href="index.php" class="btn btn-secondary">Kansela</a> </form>
    </div>
</body>
</html>