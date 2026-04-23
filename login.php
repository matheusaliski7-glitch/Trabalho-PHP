<?php
require 'session.php';
$usuarioFixo = 'admin';
$senhaHash = password_hash('123456', PASSWORD_DEFAULT);
$erro = '';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];
    if($usuario === $usuarioFixo && password_verify($senha,$senhaHash)){
        $_SESSION['logado'] = true;
        $_SESSION['usuario'] = $usuario;
        header('Location: index.php');
        exit;
    } else {
        $erro = 'Usuário ou senha inválidos';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset='UTF-8'>
<title>Login</title>
<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class='bg-dark d-flex justify-content-center align-items-center vh-100'>
<form method='POST' class='bg-white p-4 rounded shadow' style='width:350px'>
<h2 class='mb-3 text-center'>MyWallet</h2>
<?php if($erro) echo "<div class='alert alert-danger'>$erro</div>"; ?>
<input type='text' name='usuario' class='form-control mb-2' placeholder='Usuário' required>
<input type='password' name='senha' class='form-control mb-3' placeholder='Senha' required>
<button class='btn btn-primary w-100'>Entrar</button>
</form>
</body>
</html>