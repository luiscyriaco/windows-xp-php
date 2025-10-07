<?php
include '../config/conn.php'; // conexão PDO

// Se veio via POST → confirmar exclusão
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';

    if ($id) {
        try {
            $stmt = $conn->prepare("DELETE FROM fornecedores WHERE id = :id");
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                echo "<p class='xp-message success'>Fornecedor excluído com sucesso!</p>";
                echo "<script>
                    // Se a janela principal tiver a função de atualização, chama ela
                    if (window.opener && typeof window.opener.refreshSupplierTable === 'function') {
                        window.opener.refreshSupplierTable();
                    }
                    // Fecha esta janela após 800ms (tempo para mostrar a mensagem)
                    setTimeout(() => window.close(), 800);
                </script>";
            } else {
                echo "<p class='xp-message error'>Nenhum fornecedor encontrado com esse ID.</p>";
            }
        } catch (PDOException $e) {
            echo "<p class='xp-message error'>Erro ao excluir fornecedor: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    } else {
        echo "<p class='xp-message error'>ID inválido.</p>";
    }

    exit; // evita exibir o formulário abaixo
}

// Se chegou até aqui, é GET → pede confirmação
$id = $_GET['id'] ?? '';

if (!$id) {
    echo "<p class='xp-message error'>ID do fornecedor não informado.</p>";
    exit;
}

try {
    $stmt = $conn->prepare("SELECT nome_empresa FROM fornecedores WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $fornecedor = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$fornecedor) {
        echo "<p class='xp-message error'>Fornecedor não encontrado.</p>";
        exit;
    }
} catch (PDOException $e) {
    echo "<p class='xp-message error'>Erro ao buscar fornecedor: " . htmlspecialchars($e->getMessage()) . "</p>";
    exit;
}
?>

<h2>Excluir Fornecedor</h2>
<p>Tem certeza que deseja excluir o fornecedor <strong><?= htmlspecialchars($fornecedor['nome_empresa']) ?></strong>?</p>

<form method="post">
    <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
    <button type="submit">Sim, excluir</button>
</form>

<style>
    .xp-message {
        margin-top: 10px;
        padding: 6px;
        border-radius: 4px;
        font-family: Tahoma, Verdana, sans-serif;
        font-size: 12px;
    }

    .xp-message.success {
        background: #d9ffd9;
        border: 1px solid #6b6;
    }

    .xp-message.error {
        background: #ffd9d9;
        border: 1px solid #b66;
    }

    button {
        background-color: #ece9d8;
        border: 1px solid #888;
        padding: 5px 10px;
        cursor: pointer;
        font-size: 13px;
    }

    button:hover {
        background-color: #d4d0c8;
    }
</style>
