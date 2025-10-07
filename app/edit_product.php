<?php
include '../config/conn.php'; // conexão PDO

// POST → atualizar produto
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id            = $_POST['id'] ?? '';
    $nome          = $_POST['nome'] ?? '';
    $descricao     = $_POST['descricao'] ?? '';
    $quantidade    = $_POST['quantidade'] ?? '';
    $preco         = $_POST['preco'] ?? '';
    $fornecedor_id = $_POST['fornecedor_id'] ?? '';

    if ($id && $nome && $descricao && $quantidade && $preco && $fornecedor_id) {
        try {
            $stmt = $conn->prepare("
                UPDATE produtos 
                SET nome = :nome, descricao = :descricao, quantidade = :quantidade, preco = :preco, fornecedor_id = :fornecedor_id 
                WHERE id = :id
            ");
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':nome', $nome);
            $stmt->bindValue(':descricao', $descricao);
            $stmt->bindValue(':quantidade', $quantidade);
            $stmt->bindValue(':preco', $preco);
            $stmt->bindValue(':fornecedor_id', $fornecedor_id);

            if ($stmt->execute()) {
                echo "<p class='xp-message success'>Produto <strong>$nome</strong> atualizado com sucesso!</p>";
            } else {
                echo "<p class='xp-message error'>Erro ao atualizar produto.</p>";
            }
        } catch (PDOException $e) {
            echo "<p class='xp-message error'>Erro: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    } else {
        echo "<p class='xp-message error'>Preencha todos os campos.</p>";
    }
    exit;
}

// GET → exibe formulário
$id = $_GET['id'] ?? '';
if (!$id) { echo "<p class='xp-message error'>ID do produto não informado.</p>"; exit; }

try {
    $stmt = $conn->prepare("SELECT * FROM produtos WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $produto = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$produto) { echo "<p class='xp-message error'>Produto não encontrado.</p>"; exit; }
} catch (PDOException $e) {
    echo "<p class='xp-message error'>Erro: " . htmlspecialchars($e->getMessage()) . "</p>";
    exit;
}

// Pega todos os fornecedores
$fornecedores = $conn->query("SELECT id, nome_empresa FROM fornecedores ORDER BY nome_empresa ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Editar Produto</h2>

<form method="post">
    <input type="hidden" name="id" value="<?= htmlspecialchars($produto['id']) ?>">

    <div>
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required>
    </div>

    <div>
        <label for="descricao">Descrição:</label>
        <input type="text" name="descricao" id="descricao" value="<?= htmlspecialchars($produto['descricao']) ?>" required>
    </div>

    <div>
        <label for="quantidade">Quantidade:</label>
        <input type="number" name="quantidade" id="quantidade" value="<?= htmlspecialchars($produto['quantidade']) ?>" required>
    </div>

    <div>
        <label for="preco">Preço:</label>
        <input type="text" name="preco" id="preco" value="<?= htmlspecialchars($produto['preco']) ?>" required>
    </div>

    <div>
        <label for="fornecedor_id">Fornecedor:</label>
        <select name="fornecedor_id" id="fornecedor_id" required>
            <option value="">-- Selecione o fornecedor --</option>
            <?php foreach ($fornecedores as $f): ?>
                <option value="<?= $f['id'] ?>" <?= $f['id'] == $produto['fornecedor_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($f['nome_empresa']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit">Salvar Alterações</button>
</form>
