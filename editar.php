<?php

require_once 'conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    $conn->close();
    header('Location: index.php?status=nao_encontrado');
    exit;
}

$stmt = $conn->prepare('SELECT * FROM produtos WHERE id = ?');

if (!$stmt) {
    $conn->close();
    header('Location: index.php?status=erro');
    exit;
}

$stmt->bind_param('i', $id);
$stmt->execute();
$resultado = $stmt->get_result();
$produto = $resultado ? $resultado->fetch_assoc() : null;
$stmt->close();
$conn->close();

if (!$produto) {
    header('Location: index.php?status=nao_encontrado');
    exit;
}

$erro = $_GET['erro'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto - Catálogo de Produtos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="container container-estreito">
        <header class="cabecalho">
            <div>
                <h1>Editar Produto</h1>
                <p class="subtitulo">Atualize as informações do produto #<?php echo (int) $produto['id']; ?></p>
            </div>
            <a href="index.php" class="btn btn-secundario">Voltar</a>
        </header>

        <?php if ($erro === 'campos_invalidos'): ?>
            <div class="alerta alerta-erro">
                Preencha todos os campos corretamente antes de atualizar.
            </div>
        <?php endif; ?>

        <section class="card">
            <form action="atualizar.php" method="POST" class="formulario">
                <input type="hidden" name="id" value="<?php echo (int) $produto['id']; ?>">

                <div class="grupo-campo">
                    <label for="nome">Nome do Produto</label>
                    <input type="text" id="nome" name="nome" maxlength="100" required value="<?php echo htmlspecialchars($produto['nome'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="grupo-campo">
                    <label for="categoria">Categoria</label>
                    <input type="text" id="categoria" name="categoria" maxlength="255" list="lista-categorias" required value="<?php echo htmlspecialchars($produto['categoria'], ENT_QUOTES, 'UTF-8'); ?>">
                    <datalist id="lista-categorias">
                        <option value="Periféricos"></option>
                        <option value="Monitores"></option>
                        <option value="Áudio"></option>
                        <option value="Computadores"></option>
                        <option value="Acessórios"></option>
                        <option value="Armazenamento"></option>
                    </datalist>
                </div>

                <div class="linha-campos">
                    <div class="grupo-campo">
                        <label for="preco">Preço (R$)</label>
                        <input type="number" id="preco" name="preco" step="0.01" min="0" required value="<?php echo htmlspecialchars(number_format((float) $produto['preco'], 2, '.', ''), ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div class="grupo-campo">
                        <label for="data_cadastro">Data de Cadastro</label>
                        <input type="date" id="data_cadastro" name="data_cadastro" required value="<?php echo htmlspecialchars($produto['data_cadastro'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                </div>

                <div class="grupo-campo">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="Ativo" <?php echo $produto['status'] === 'Ativo' ? 'selected' : ''; ?>>Ativo</option>
                        <option value="Inativo" <?php echo $produto['status'] === 'Inativo' ? 'selected' : ''; ?>>Inativo</option>
                    </select>
                </div>

                <div class="acoes-formulario">
                    <a href="index.php" class="btn btn-secundario">Cancelar</a>
                    <button type="submit" class="btn btn-primario">Salvar Alterações</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
