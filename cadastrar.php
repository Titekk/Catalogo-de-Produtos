<?php

$erro = $_GET['erro'] ?? '';
$hoje = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Produto - Catálogo de Produtos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="container container-estreito">
        <header class="cabecalho">
            <div>
                <h1>Cadastrar Produto</h1>
                <p class="subtitulo">Preencha os dados para adicionar um novo item ao catálogo</p>
            </div>
            <a href="index.php" class="btn btn-secundario">Voltar</a>
        </header>

        <?php if ($erro === 'campos_invalidos'): ?>
            <div class="alerta alerta-erro">
                Preencha todos os campos corretamente antes de salvar.
            </div>
        <?php endif; ?>

        <section class="card">
            <form action="salvar.php" method="POST" class="formulario">
                <div class="grupo-campo">
                    <label for="nome">Nome do Produto</label>
                    <input type="text" id="nome" name="nome" maxlength="100" required placeholder="Ex: Teclado Mecânico RGB">
                </div>

                <div class="grupo-campo">
                    <label for="categoria">Categoria</label>
                    <input type="text" id="categoria" name="categoria" maxlength="255" list="lista-categorias" required placeholder="Ex: Periféricos">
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
                        <input type="number" id="preco" name="preco" step="0.01" min="0" required placeholder="0.00">
                    </div>

                    <div class="grupo-campo">
                        <label for="data_cadastro">Data de Cadastro</label>
                        <input type="date" id="data_cadastro" name="data_cadastro" value="<?php echo htmlspecialchars($hoje, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                </div>

                <div class="grupo-campo">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="Ativo" selected>Ativo</option>
                        <option value="Inativo">Inativo</option>
                    </select>
                </div>

                <div class="acoes-formulario">
                    <a href="index.php" class="btn btn-secundario">Cancelar</a>
                    <button type="submit" class="btn btn-primario">Salvar Produto</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
