<?php
// Verifica se veio via POST — se sim, processa o cadastro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include '../config/conn.php'; // $conn é PDO

    $nome          = $_POST['nome'] ?? '';
    $descricao     = $_POST['descricao'] ?? '';
    $quantidade    = $_POST['quantidade'] ?? '';
    $preco         = $_POST['preco'] ?? '';
    $fornecedor_id = $_POST['fornecedor_id'] ?? '';

    if ($nome && $descricao && $quantidade && $preco && $fornecedor_id) {
        try {
            $stmt = $conn->prepare("
                INSERT INTO produtos (nome, descricao, quantidade, preco, fornecedor_id) 
                VALUES (:nome, :descricao, :quantidade, :preco, :fornecedor_id)
            ");
            $stmt->execute([
                ':nome' => $nome,
                ':descricao' => $descricao,
                ':quantidade' => $quantidade,
                ':preco' => $preco,
                ':fornecedor_id' => $fornecedor_id
            ]);

            echo "<p class='xp-message success'>Produto <strong>$nome</strong> cadastrado com sucesso!</p>";
        } catch (PDOException $e) {
            echo "<p class='xp-message error'>Erro ao cadastrar produto: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    } else {
        echo "<p class='xp-message error'>Preencha todos os campos.</p>";
    }

    exit; // evita renderizar o formulário novamente
}

// Pega lista de fornecedores para o select
include '../config/conn.php';
$fornecedores = $conn->query("SELECT id, nome_empresa FROM fornecedores ORDER BY nome_empresa ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Cadastro de Produto</h2>

<form method="post">
    <div>
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" required />
    </div>

    <div>
        <label for="descricao">Descrição:</label>
        <input type="text" name="descricao" id="descricao" required />
    </div>

    <div>
        <label for="quantidade">Quantidade:</label>
        <input type="number" name="quantidade" id="quantidade" required />
    </div>

    <div>
        <label for="preco">Preço:</label>
        <input type="text" name="preco" id="preco" required />
    </div>

    <div>
        <label for="fornecedor_id">Fornecedor:</label>
        <select name="fornecedor_id" id="fornecedor_id" required>
            <option value="">-- Selecione o fornecedor --</option>
            <?php foreach ($fornecedores as $f): ?>
                <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['nome_empresa']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit">Cadastrar</button>
</form>
