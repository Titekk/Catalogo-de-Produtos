<?php

require_once 'conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    $conn->close();
    header('Location: index.php?status=nao_encontrado');
    exit;
}

$stmt = $conn->prepare('DELETE FROM produtos WHERE id = ?');

if (!$stmt) {
    $conn->close();
    header('Location: index.php?status=erro');
    exit;
}

$stmt->bind_param('i', $id);
$stmt->execute();
$linhasAfetadas = $stmt->affected_rows;
$stmt->close();
$conn->close();

if ($linhasAfetadas > 0) {
    header('Location: index.php?status=excluido');
    exit;
}

header('Location: index.php?status=erro');
exit;
