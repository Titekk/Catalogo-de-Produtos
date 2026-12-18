<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

require_once 'conexao.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nome = trim($_POST['nome'] ?? '');
$categoria = trim($_POST['categoria'] ?? '');
$precoBruto = $_POST['preco'] ?? '';
$dataCadastro = trim($_POST['data_cadastro'] ?? '');
$status = trim($_POST['status'] ?? '');

if (!$id || $id <= 0) {
    $conn->close();
    header('Location: index.php?status=nao_encontrado');
    exit;
}

$dataObj = DateTime::createFromFormat('Y-m-d', $dataCadastro);
$dataValida = $dataObj && $dataObj->format('Y-m-d') === $dataCadastro;
$precoValido = is_numeric($precoBruto) && (float) $precoBruto >= 0;
$statusValido = in_array($status, ['Ativo', 'Inativo'], true);

if ($nome === '' || $categoria === '' || !$precoValido || !$dataValida || !$statusValido) {
    $conn->close();
    header('Location: editar.php?id=' . $id . '&erro=campos_invalidos');
    exit;
}

$preco = (float) $precoBruto;

$stmt = $conn->prepare('UPDATE produtos SET nome = ?, categoria = ?, preco = ?, data_cadastro = ?, status = ? WHERE id = ?');

if (!$stmt) {
    $conn->close();
    header('Location: index.php?status=erro');
    exit;
}

$stmt->bind_param('ssdssi', $nome, $categoria, $preco, $dataCadastro, $status, $id);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header('Location: index.php?status=atualizado');
    exit;
}

$stmt->close();
$conn->close();
header('Location: index.php?status=erro');
exit;
