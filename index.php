<?php
require 'session.php';
require 'funcoes.php';
if(!isset($_SESSION['logado'])){ header('Location: login.php'); exit; }
if($_SERVER['REQUEST_METHOD']=='POST'){
    $_SESSION['transacoes'][] = [
    'nome' => $_POST['nome'],
    'valor' => floatval($_POST['valor']),
    'tipo' => $_POST['tipo'],
    'data' => date('d/m/Y H:i')
];
}
if(isset($_GET['limpar'])) $_SESSION['transacoes'] = [];
$trs = $_SESSION['transacoes'];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset='UTF-8'>
<title>Painel</title>
<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class='bg-light'>
<nav class='navbar navbar-dark bg-dark px-3'>
<span class='navbar-brand'>MyWallet</span>
<div>
<span class='text-white me-3'>Olá, <?php echo $_SESSION['usuario']; ?></span>
<a href='logout.php' class='btn btn-danger btn-sm'>Sair</a>
</div>
</nav>
<div class='container mt-4'>
<div class='row g-3'>
<div class='col-md-4'><div class='card p-3'><b>Receitas</b><h3 class='text-success'><?php echo real(totalReceitas($trs)); ?></h3></div></div>
<div class='col-md-4'><div class='card p-3'><b>Despesas</b><h3 class='text-danger'><?php echo real(totalDespesas($trs)); ?></h3></div></div>
<div class='col-md-4'><div class='card p-3 bg-primary text-white'><b>Saldo</b><h3><?php echo real(saldo($trs)); ?></h3></div></div>
</div>
<form method='POST' class='card p-3 mt-4'>
<h5>Nova Transação</h5>
<div class='row g-2'>
<div class='col-md-5'><input name='nome' class='form-control' placeholder='Descrição' required></div>
<div class='col-md-3'><input type='number' step='0.01' name='valor' class='form-control' required></div>
<div class='col-md-2'>
<select name='tipo' class='form-select'>
<option value='receita'>Receita</option>
<option value='despesa'>Despesa</option>
</select>
</div>
<div class='col-md-2'><button class='btn btn-dark w-100'>Adicionar</button></div>
</div>
</form>
<a href='historico.php' class='btn btn-outline-secondary mt-3'>Ver Histórico</a>
</div>
</body>
</html>