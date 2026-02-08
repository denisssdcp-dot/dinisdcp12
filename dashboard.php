<?php
include "main.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();}
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <style>
    /* Reset sederhana */
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
    }

    body {
      background-color: #f0f2f5;
      padding: 20px;
    }

    /* Container dashboard */
    .dashboard-container {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      gap: 20px; /* jarak antar card */
      flex-wrap: wrap; /* card turun jika layar kecil */
    }

    /* Card */
    .card {
      background-color: #fff;
      padding: 20px;
      flex: 1 1 30%; /* tiga card berdampingan, responsive */
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      min-width: 250px;
      text-align: center;
      transition: transform 0.2s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card h3 {
      margin-bottom: 10px;
      color: #333;
    }

    .card p {
      color: #666;
      font-size: 14px;
      line-height: 1.4;
    }
  </style>
</head>
<body>

  <h1 style="margin-bottom:20px; text-align:center;">Dashboard</h1>

  <div class="dashboard-container">
    <div class="card">
      <h3>Media Desportiva</h3>
      <p>Media Desportiva mak plataforma ka servisu ida ne'ebe fó informasaun, novidadi no analiza kona ba desportu. Ne’e bele inklui notísia, video, reportajen, entrevista ho atleta, ligasaun, no eventus desportivu. Objetivu mak mantén publiko atualizadu kona ba kagi desportivu no stimulá interes no partisipasaun iha desportu.</p>
    </div>
    <div class="card">
      <h3>Media Estudante</h3>
      <p>Media Estudante mak plataforma ka servisu ida ne'ebe fó informasaun, novidadi no analisamentu kona ba estudante no atividada akademiku. Ne’e bele inklui notísia, eventu akademiku, programa estudantil, entrevista ho estudante, no fasilita komunikasaun iha komunidade universitariu. Objetivu mak mantén estudante atualizadu, motivadu no partisipativu iha atividada edukativu.</p>
    </div>
    <div class="card">
      <h3>Media Equipamentos Informaticos</h3>
      <p>Media Equipamentos Informáticos mak plataforma ne'ebe fó informasaun, novidadi no analisamentu kona ba komputador, laptop, printer, router, e outros equipamentos informátiku, inklui tutorial, review, no manan utilizasaun.</p>
    </div>
  </div>

</body>
</html>

