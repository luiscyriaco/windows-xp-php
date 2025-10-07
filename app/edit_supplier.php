<?php
include '../config/conn.php'; // conexão PDO

// Verifica se veio via POST (atualização)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id           = $_POST['id'] ?? '';
    $nome_empresa = $_POST['nome_empresa'] ?? '';
    $cnpj         = $_POST['cnpj'] ?? '';
    $telefone     = $_POST['telefone'] ?? '';
    $email        = $_POST['email'] ?? '';
    $endereco     = $_POST['endereco'] ?? '';

    if ($id && $nome_empresa && $cnpj && $telefone && $email && $endereco) {
        try {
            $stmt = $conn->prepare("
                UPDATE fornecedores 
                SET nome_empresa = :nome_empresa, cnpj = :cnpj, telefone = :telefone, email = :email, endereco = :endereco 
                WHERE id = :id
            ");
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':nome_empresa', $nome_empresa);
            $stmt->bindValue(':cnpj', $cnpj);
            $stmt->bindValue(':telefone', $telefone);
            $stmt->bindValue(':email', $email);
            $stmt->bindValue(':endereco', $endereco);

            if ($stmt->execute()) {
                echo "<p class='xp-message success'>Fornecedor <strong>$nome_empresa</strong> atualizado com sucesso!</p>";
            } else {
                echo "<p class='xp-message error'>Erro ao atualizar fornecedor.</p>";
            }
        } catch (PDOException $e) {
            echo "<p class='xp-message error'>Erro: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    } else {
        echo "<p class='xp-message error'>Preencha todos os campos.</p>";
    }

    exit; // Impede renderização do formulário novamente
}

// Se chegou até aqui, é GET — exibe o formulário com dados existentes
$id = $_GET['id'] ?? '';

if (!$id) {
    echo "<p class='xp-message error'>ID do fornecedor não informado.</p>";
    exit;
}

try {
    $stmt = $conn->prepare("SELECT * FROM fornecedores WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $fornecedor = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$fornecedor) {
        echo "<p class='xp-message error'>Fornecedor não encontrado.</p>";
        exit;
    }
} catch (PDOException $e) {
    echo "<p class='xp-message error'>Erro: " . htmlspecialchars($e->getMessage()) . "</p>";
    exit;
}
?>

<h2>Editar Fornecedor</h2>

<form method="post">
    <input type="hidden" name="id" value="<?= htmlspecialchars($fornecedor['id']) ?>">

    <div>
        <label for="nome_empresa">Nome da Empresa:</label>
        <input type="text" name="nome_empresa" id="nome_empresa" value="<?= htmlspecialchars($fornecedor['nome_empresa']) ?>" required>
    </div>

    <div>
        <label for="cnpj">CNPJ:</label>
        <input type="text" name="cnpj" id="cnpj" value="<?= htmlspecialchars($fornecedor['cnpj']) ?>" required>
    </div>

    <div>
        <label for="telefone">Telefone:</label>
        <input type="tel" name="telefone" id="telefone" value="<?= htmlspecialchars($fornecedor['telefone']) ?>" required>
    </div>

    <div>
        <label for="email">E-mail:</label>
        <input type="email" name="email" id="email" value="<?= htmlspecialchars($fornecedor['email']) ?>" required>
    </div>

    <div>
        <label for="endereco">Endereço:</label>
        <input type="text" name="endereco" id="endereco" value="<?= htmlspecialchars($fornecedor['endereco']) ?>" required>
    </div>

    <button type="submit">Salvar Alterações</button>
</form>
