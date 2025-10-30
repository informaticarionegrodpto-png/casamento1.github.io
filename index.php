<?php include 'conexao.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Casamento</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            background: #f8f6f2;
            color: #3d3d3d;
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 900px;
            margin: 40px auto 40px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            padding: 32px 24px;
        }
        h1, h2 {
            text-align: center;
            color: #b89b72;
            margin-bottom: 16px;
        }
        h1 {
            font-size: 2.5em;
            margin-top: 0;
        }
        h2 {
            font-size: 1.5em;
        }
        .admin-link {
            display: block;
            text-align: right;
            margin-bottom: 12px;
        }
        .admin-link a {
            color: #b89b72;
            text-decoration: none;
            font-weight: bold;
        }
        .historia {
            background: #f6ede4;
            border-radius: 10px;
            padding: 18px 20px;
            margin-bottom: 32px;
            font-size: 1.1em;
        }
        .presentes-lista {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            justify-content: center;
        }
        .presente-card {
            background: #f6ede4;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            padding: 18px 22px;
            min-width: 220px;
            max-width: 260px;
            flex: 1 1 220px;
        }
        .presente-card strong {
            color: #b89b72;
            font-size: 1.15em;
        }
        .presente-card em {
            color: #a89c8c;
            font-size: .95em;
        }
        /* Carrossel simples */
        .carrossel-wrapper {
            overflow-x: auto;
            white-space: nowrap;
            padding-bottom: 10px;
        }
        .carrossel-item {
            display: inline-block;
            background: #f6ede4;
            border-radius: 10px;
            margin-right: 12px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .carrossel-item img {
            width: 180px; height: 180px; object-fit: cover; border-radius: 10px 10px 0 0; display:block; 
        }
        .carrossel-item small {
            display:block; padding:8px; color:#7a6a4f; font-size:.98em; background:#f6ede4; border-radius:0 0 10px 10px
        }
        @media (max-width:600px) {
            .container { padding:12px; }
            .presentes-lista { flex-direction: column; gap:10px;}
            .presente-card { max-width:none; min-width:auto;}
            .carrossel-item img { width:100vw; max-width:220px; height:auto;}
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="admin-link"><a href="admin/login.php">Painel Admin</a></div>
        <h1>Bem-vindos ao nosso casamento!</h1>

        <h2>Nossa História</h2>
        <div class="historia">
        <?php
          $res = mysqli_query($conn, "SELECT conteudo FROM historia LIMIT 1");
          if ($row = mysqli_fetch_assoc($res)) echo nl2br($row['conteudo']);
          else echo "História ainda não cadastrada.";
        ?>
        </div>

        <h2>Lista de Presentes</h2>
        <div class="presentes-lista">
        <?php
          $res = mysqli_query($conn, "SELECT * FROM presentes");
          while ($row = mysqli_fetch_assoc($res)) {
              echo "<div class='presente-card'>";
              echo "<strong>".htmlspecialchars($row['nome'])."</strong><br>";
              echo "<div>".htmlspecialchars($row['descricao'])."</div>";
              echo "<em>Status: ".htmlspecialchars($row['status'])."</em>";
              echo "</div>";
          }
        ?>
        </div>

        <h2>Fotos do Casal</h2>
        <div class="carrossel-wrapper">
        <?php
          $res = mysqli_query($conn, "SELECT * FROM fotos");
          while ($row = mysqli_fetch_assoc($res)) {
              echo "<div class='carrossel-item'>";
              echo "<img src='uploads/".htmlspecialchars($row['arquivo'])."' alt='Foto do casal' />";
              echo "<small>".htmlspecialchars($row['legenda'])."</small>";
              echo "</div>";
          }
        ?>
        </div>
    </div>
</body>
</html>