<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

require_once 'conexao.php';

$nome = trim($_POST['nome'] ?? '');
$categoria = trim($_POST['categoria'] ?? '');
$precoBruto = $_POST['preco'] ?? '';
$dataCadastro = trim($_POST['data_cadastro'] ?? '');
$status = trim($_POST['status'] ?? '');

$dataObj = DateTime::createFromFormat('Y-m-d', $dataCadastro);
$dataValida = $dataObj && $dataObj->format('Y-m-d') === $dataCadastro;
$precoValido = is_numeric($precoBruto) && (float) $precoBruto >= 0;
$statusValido = in_array($status, ['Ativo', 'Inativo'], true);

if ($nome === '' || $categoria === '' || !$precoValido || !$dataValida || !$statusValido) {
    $conn->close();
    header('Location: cadastrar.php?erro=campos_invalidos');
    exit;
}

$preco = (float) $precoBruto;

$stmt = $conn->prepare('INSERT INTO produtos (nome, categoria, preco, data_cadastro, status) VALUES (?, ?, ?, ?, ?)');

if (!$stmt) {
    $conn->close();
    header('Location: index.php?status=erro');
    exit;
}

$stmt->bind_param('ssdss', $nome, $categoria, $preco, $dataCadastro, $status);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header('Location: index.php?status=cadastrado');
    exit;
}

$stmt->close();
$conn->close();
header('Location: index.php?status=erro');
exit;
