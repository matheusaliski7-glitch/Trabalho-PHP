<?php
require 'session.php';
require 'funcoes.php';
if(!isset($_SESSION['logado'])){ header('Location: login.php'); exit; }

if(isset($_GET['zerar'])){
    $_SESSION['transacoes'] = [];
    header('Location: historico.php');
    exit;
}

if(isset($_GET['remover'])){
    $id = intval($_GET['remover']);
    if(isset($_SESSION['transacoes'][$id])){
        unset($_SESSION['transacoes'][$id]);
        $_SESSION['transacoes'] = array_values($_SESSION['transacoes']);
    }
    header('Location: historico.php');
    exit;
}

$trs = $_SESSION['transacoes'];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset='UTF-8'>
<title>Histórico</title>
<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class='bg-light'>
<div class='container mt-4'>
<div class='d-flex justify-content-between align-items-center mb-3'>
<h2>Histórico</h2>
<div>
<a href='index.php' class='btn btn-primary me-2'>Voltar</a>
<a href='historico.php?zerar=1' class='btn btn-danger'>Zerar</a>
</div>
</div>
<table class='table table-bordered bg-white align-middle'>
<tr><th>Data</th><th>Descrição</th><th>Categoria</th><th>Valor</th><th>Ações</th></tr>
<?php foreach($trs as $i => $t): ?>
<tr>
<td><?php echo date('d/m/Y H:i'); ?></td>
<td><?php echo $t['nome']; ?></td>
<td>
<?php if($t['tipo']=='despesa'){ ?>
<span class='text-danger fw-bold'>Despesa</span>
<?php } else { ?>
<span class='text-success fw-bold'>Receita</span>
<?php } ?>
</td>
<td>
<?php if($t['tipo']=='despesa'){ ?>
<span class='text-danger fw-bold'>- <?php echo real($t['valor']); ?></span>
<?php } else { ?>
<span class='text-success fw-bold'>+ <?php echo real($t['valor']); ?></span>
<?php } ?>
</td>
<td>
<a href='historico.php?remover=<?php echo $i; ?>' class='btn btn-sm btn-outline-danger'>X</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>
</body>
</html>