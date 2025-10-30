<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
include '../conexao.php';

// Editar história
if (isset($_POST['historia'])) {
    $conteudo = mysqli_real_escape_string($conn, $_POST['conteudo']);
    if (mysqli_num_rows(mysqli_query($conn, "SELECT * FROM historia")) == 0)
        mysqli_query($conn, "INSERT INTO historia (conteudo) VALUES ('$conteudo')");
    else
        mysqli_query($conn, "UPDATE historia SET conteudo='$conteudo' LIMIT 1");
}

// Adicionar presente
if (isset($_POST['add_presente'])) {
    $nome = mysqli_real_escape_string($conn, $_POST['nome']);
    $descricao = mysqli_real_escape_string($conn, $_POST['descricao']);
    mysqli_query($conn, "INSERT INTO presentes (nome, descricao) VALUES ('$nome', '$descricao')");
}

// Remover presente
if (isset($_GET['del_presente'])) {
    $id = intval($_GET['del_presente']);
    mysqli_query($conn, "DELETE FROM presentes WHERE id=$id");
}

// Editar presente
if (isset($_POST['edit_presente'])) {
    $id = intval($_POST['id']);
    $nome = mysqli_real_escape_string($conn, $_POST['nome']);
    $descricao = mysqli_real_escape_string($conn, $_POST['descricao']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE presentes SET nome='$nome', descricao='$descricao', status='$status' WHERE id=$id");
}

// Upload de foto
if (isset($_POST['add_foto']) && isset($_FILES['arquivo'])) {
    $legenda = mysqli_real_escape_string($conn, $_POST['legenda']);
    if ($_FILES['arquivo']['error'] == 0) {
        $ext = pathinfo($_FILES['arquivo']['name'], PATHINFO_EXTENSION);
        $nome_arquivo = uniqid().'.'.$ext;
        move_uploaded_file($_FILES['arquivo']['tmp_name'], "../uploads/$nome_arquivo");
        mysqli_query($conn, "INSERT INTO fotos (arquivo, legenda) VALUES ('$nome_arquivo', '$legenda')");
    }
}

// Remover foto
if (isset($_GET['del_foto'])) {
    $id = intval($_GET['del_foto']);
    $res = mysqli_query($conn, "SELECT arquivo FROM fotos WHERE id=$id");
    if ($row = mysqli_fetch_assoc($res)) {
        @unlink("../uploads/".$row['arquivo']);
        mysqli_query($conn, "DELETE FROM fotos WHERE id=$id");
    }
}

// Buscar dados atuais
$historia = '';
$res = mysqli_query($conn, "SELECT conteudo FROM historia LIMIT 1");
if ($row = mysqli_fetch_assoc($res)) $historia = $row['conteudo'];
?>
<!DOCTYPE html>
<html>
<head><title>Painel Admin</title></head>
<body>
<h2>Painel Admin</h2>
<a href="logout.php">Sair</a>

<h3>Editar História do Casal</h3>
<form method="post">
<textarea name="conteudo" rows="5" cols="50"><?= htmlspecialchars($historia) ?></textarea><br>
<input type="submit" name="historia" value="Salvar">
</form>

<h3>Adicionar Presente</h3>
<form method="post">
Nome: <input type="text" name="nome" required><br>
Descrição: <input type="text" name="descricao" required><br>
<input type="submit" name="add_presente" value="Adicionar">
</form>

<h3>Presentes Cadastrados</h3>
<table border=1 cellpadding=5>
<tr><th>Nome</th><th>Descrição</th><th>Status</th><th>Ações</th></tr>
<?php
$res = mysqli_query($conn, "SELECT * FROM presentes");
while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>";
    echo "<form method='post'>";
    echo "<td><input type='text' name='nome' value='".htmlspecialchars($row['nome'])."'></td>";
    echo "<td><input type='text' name='descricao' value='".htmlspecialchars($row['descricao'])."'></td>";
    echo "<td><select name='status'>";
    foreach(['disponivel','reservado','comprado'] as $s)
        echo "<option value='$s'".($row['status']==$s?' selected':'').">$s</option>";
    echo "</select></td>";
    echo "<td>";
    echo "<input type='hidden' name='id' value='".$row['id']."'>";
    echo "<input type='submit' name='edit_presente' value='Salvar'> ";
    echo "<a href='?del_presente=".$row['id']."' onclick=\"return confirm('Remover?')\">Remover</a>";
    echo "</td></form></tr>";
}
?>
</table>

<h3>Adicionar Foto (Upload)</h3>
<form method="post" enctype="multipart/form-data">
Arquivo: <input type="file" name="arquivo" required><br>
Legenda: <input type="text" name="legenda"><br>
<input type="submit" name="add_foto" value="Enviar">
</form>

<h3>Fotos Cadastradas</h3>
<table border=1 cellpadding=5>
<tr><th>Foto</th><th>Legenda</th><th>Ações</th></tr>
<?php
$res = mysqli_query($conn, "SELECT * FROM fotos");
while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>";
    echo "<td><img src='../uploads/".$row['arquivo']."' width='80'></td>";
    echo "<td>".htmlspecialchars($row['legenda'])."</td>";
    echo "<td><a href='?del_foto=".$row['id']."' onclick=\"return confirm('Remover foto?')\">Remover</a></td>";
    echo "</tr>";
}
?>
</table>

</body>
</html>