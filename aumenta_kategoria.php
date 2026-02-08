<?php

$content = "<h1>Formulariu Aumenta Dadus</h1><p>Dadus Kategoria!</p>";
include "main.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();}

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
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
        
        <form action="input_kategoria.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="nrn_kategoria" class="form-label">Naran Kategoria</label>
                <input type="text" class="form-control" id="nrn_kategoria" name="nrn_kategoria" required>
            </div>
            <div class="mb-3">
                <label for="obs" class="form-label">Observaun</label>
                <input type="text" class="form-control" id="obs" name="obs" required>
            </div>
            <button type="submit" class="btn btn-primary" name="submit">Submete Dadus</button>
            <a href="kategoria.php" class="btn btn-danger">Kansela</a> </form>
    </div>
</body>
</html>