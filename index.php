<?php

require_once 'conexao.php';

$sql = 'SELECT * FROM produtos ORDER BY id DESC';
$resultado = $conn->query($sql);

$status = $_GET['status'] ?? '';
$mensagens = [
    'cadastrado' => ['tipo' => 'sucesso', 'texto' => 'Produto cadastrado com sucesso!'],
    'atualizado' => ['tipo' => 'sucesso', 'texto' => 'Produto atualizado com sucesso!'],
    'excluido' => ['tipo' => 'sucesso', 'texto' => 'Produto excluído com sucesso!'],
    'erro' => ['tipo' => 'erro', 'texto' => 'Ocorreu um erro ao processar a operação.'],
    'nao_encontrado' => ['tipo' => 'erro', 'texto' => 'Produto não encontrado.'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Produtos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="container">
        <header class="cabecalho">
            <div>
                <h1>Catálogo de Produtos</h1>
                <p class="subtitulo">Gerenciamento de inventário e estoque da loja</p>
            </div>
            <a href="cadastrar.php" class="btn btn-primario">Cadastrar Novo Produto</a>
        </header>

        <?php if (isset($mensagens[$status])): ?>
            <div class="alerta alerta-<?php echo $mensagens[$status]['tipo']; ?>">
                <?php echo htmlspecialchars($mensagens[$status]['texto'], ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <section class="card">
            <?php if ($resultado && $resultado->num_rows > 0): ?>
                <div class="tabela-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Categoria</th>
                                <th>Preço</th>
                                <th>Data de Cadastro</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($produto = $resultado->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo (int) $produto['id']; ?></td>
                                    <td><?php echo htmlspecialchars($produto['nome'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($produto['categoria'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>R$ <?php echo number_format((float) $produto['preco'], 2, ',', '.'); ?></td>
                                    <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($produto['data_cadastro'])), ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
                                        <?php $classeStatus = $produto['status'] === 'Ativo' ? 'badge-ativo' : 'badge-inativo'; ?>
                                        <span class="badge <?php echo $classeStatus; ?>">
                                            <?php echo htmlspecialchars($produto['status'], ENT_QUOTES, 'UTF-8'); ?>
                                        </span>
                                    </td>
                                    <td class="acoes">
                                        <a href="editar.php?id=<?php echo (int) $produto['id']; ?>" class="btn btn-editar">Editar</a>
                                        <a href="excluir.php?id=<?php echo (int) $produto['id']; ?>" class="btn btn-excluir" onclick="return confirm('Tem certeza que deseja excluir este produto?');">Excluir</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="vazio">
                    <p>Nenhum produto cadastrado no catálogo até o momento.</p>
                    <a href="cadastrar.php" class="btn btn-primario">Cadastrar primeiro produto</a>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
<?php
$conn->close();
