<?php
require "DB/config.php";

if (isset($_POST['id_kategoria'])) {

    $id = $_POST['id_kategoria'];
    $nrn_kategoria = $_POST['nrn_kategoria'];
    $obs = $_POST['obs'];

        $sql = "UPDATE tbl_kategoria SET nrn_kategoria=:nrn_kategoria, obs=:obs WHERE id_kategoria=:id_kategoria";
        $stmt2 = $pdo->prepare($sql);
        $stmt2->execute([
            ':id_kategoria' => $id,
            ':nrn_kategoria' => $nrn_kategoria,
            ':obs' => $obs
        ]);
    } 

    header("Location: kategoria.php");
    exit();
?>
