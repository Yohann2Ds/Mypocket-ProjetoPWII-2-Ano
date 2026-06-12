<?php

declare(strict_types=1);

session_start();

require_once 'classes/Carteira.php';

if (!isset($_SESSION['carteira'])) {
    $_SESSION['carteira'] = serialize(new Carteira());
}

$carteira = unserialize($_SESSION['carteira']);

$mensagem = $_SESSION['mensagem'] ?? '';
$erro = $_SESSION['erro'] ?? '';

unset($_SESSION['mensagem']);
unset($_SESSION['erro']);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>MyPocket</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h1 class="text-center mb-4">MyPocket</h1>

<div class="card mb-4">
<div class="card-body">

<h3>
Saldo Atual:
<span class="text-primary">
R$ <?= number_format(
    $carteira->getSaldo(),
    2,
    ',',
    '.'
); ?>
</span>
</h3>

</div>
</div>

<?php if ($mensagem): ?>
<div class="alert alert-success">
<?= $mensagem ?>
</div>
<?php endif; ?>

<?php if ($erro): ?>
<div class="alert alert-danger">
<?= $erro ?>
</div>
<?php endif; ?>

<div class="card mb-4">
<div class="card-header">
Nova Transação
</div>

<div class="card-body">

<form action="processa.php" method="POST">

<div class="mb-3">
<label class="form-label">Tipo</label>

<select name="tipo"
class="form-select"
required>

<option value="receita">
Receita
</option>

<option value="despesa">
Despesa
</option>

</select>
</div>

<div class="mb-3">
<label class="form-label">
Descrição
</label>

<input type="text"
name="descricao"
class="form-control"
required>
</div>

<div class="mb-3">
<label class="form-label">
Valor
</label>

<input type="number"
step="0.01"
name="valor"
class="form-control"
required>
</div>

<div class="mb-3">
<label class="form-label">
Data
</label>

<input type="date"
name="data"
class="form-control"
required>
</div>

<button
type="submit"
class="btn btn-primary">
Cadastrar
</button>

</form>

</div>
</div>

<div class="card">

<div class="card-header">
Extrato
</div>

<div class="card-body">

<table class="table table-striped">

<thead>

<tr>
<th>Data</th>
<th>Descrição</th>
<th>Tipo</th>
<th>Valor</th>
</tr>

</thead>

<tbody>

<?php foreach ($carteira->getHistorico() as $t): ?>

<tr>

<td><?= $t->getData(); ?></td>

<td><?= $t->getDescricao(); ?></td>

<td>

<?php if ($t->getTipo() === 'Entrada'): ?>

<span class="badge bg-success">
Entrada
</span>

<?php else: ?>

<span class="badge bg-danger">
Saída
</span>

<?php endif; ?>

</td>

<td>

<?php if ($t->getTipo() === 'Entrada'): ?>

<span class="text-success">
+ R$ <?= number_format(
$t->getValor(),
2,
',',
'.'
); ?>
</span>

<?php else: ?>

<span class="text-danger">
- R$ <?= number_format(
$t->getValor(),
2,
',',
'.'
); ?>
</span>

<?php endif; ?>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>