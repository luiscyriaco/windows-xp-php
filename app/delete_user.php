<?php
include '../config/conn.php'; // conexão PDO

// POST → confirmar exclusão
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';

    if ($id) {
        try {
            $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = :id");
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                echo "<p class='xp-message success'>Usuário excluído com sucesso!</p>";
                echo "<script>
                    // Se a janela principal tiver a função de atualização, chama ela
                    if (window.opener && typeof window.opener.refreshUserTable === 'function') {
                        window.opener.refreshUserTable();
                    }
                    // Fecha esta janela após 800ms (tempo para mostrar a mensagem)
                    setTimeout(() => window.close(), 800);
                </script>";
            } else {
                echo "<p class='xp-message error'>Nenhum usuário encontrado com esse ID.</p>";
            }
        } catch (PDOException $e) {
            echo "<p class='xp-message error'>Erro ao excluir usuário: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    } else {
        echo "<p class='xp-message error'>ID inválido.</p>";
    }

    exit; // evita exibir o formulário abaixo
}

// GET → pede confirmação
$id = $_GET['id'] ?? '';

if (!$id) {
    echo "<p class='xp-message error'>ID do usuário não informado.</p>";
    exit;
}

try {
    $stmt = $conn->prepare("SELECT nome FROM usuarios WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        echo "<p class='xp-message error'>Usuário não encontrado.</p>";
        exit;
    }
} catch (PDOException $e) {
    echo "<p class='xp-message error'>Erro ao buscar usuário: " . htmlspecialchars($e->getMessage()) . "</p>";
    exit;
}
?>

<h2>Excluir Usuário</h2>
<p>Tem certeza que deseja excluir o usuário <strong><?= htmlspecialchars($usuario['nome']) ?></strong>?</p>

<form method="post">
    <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
    <button type="submit">Sim, excluir</button>
    <button type="button" onclick="window.close()">Cancelar</button>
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
