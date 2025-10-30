<?php
session_start();
include '../conexao.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $senha = md5($_POST['senha']);
    $res = mysqli_query($conn, "SELECT * FROM admin WHERE usuario='$usuario' AND senha='$senha'");
    if (mysqli_num_rows($res) == 1) {
        $_SESSION['admin'] = $usuario;
        header("Location: dashboard.php");
        exit;
    } else {
        $erro = "Usuário ou senha inválidos!";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Login Admin</title></head>
<body>
<h2>Login Admin</h2>
<?php if (isset($erro)) echo "<p style='color:red;'>$erro</p>"; ?>
<form method="post">
Usuário: <input type="text" name="usuario"><br>
Senha: <input type="password" name="senha"><br>
<input type="submit" value="Entrar">
</form>
<a href="../index.php">Voltar ao site</a>
</body>
</html>