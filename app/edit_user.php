<?php
include '../config/conn.php'; // conexão PDO

// POST → atualizar usuário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id    = $_POST['id'] ?? '';
    $nome  = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? ''; // nova senha (opcional)

    if ($id && $nome && $email) {
        try {
            if ($senha) {
                // Atualiza com nova senha criptografada
                $hashed = password_hash($senha, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("
                    UPDATE usuarios
                    SET nome = :nome, email = :email, senha = :senha
                    WHERE id = :id
                ");
                $stmt->bindValue(':senha', $hashed);
            } else {
                // Atualiza sem alterar a senha
                $stmt = $conn->prepare("
                    UPDATE usuarios
                    SET nome = :nome, email = :email
                    WHERE id = :id
                ");
            }

            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':nome', $nome);
            $stmt->bindValue(':email', $email);

            if ($stmt->execute()) {
                echo "<p class='xp-message success'>Usuário <strong>$nome</strong> atualizado com sucesso!</p>";
            } else {
                echo "<p class='xp-message error'>Erro ao atualizar usuário.</p>";
            }
        } catch (PDOException $e) {
            echo "<p class='xp-message error'>Erro: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    } else {
        echo "<p class='xp-message error'>Preencha todos os campos obrigatórios.</p>";
    }
    exit;
}

// GET → exibe formulário
$id = $_GET['id'] ?? '';
if (!$id) { echo "<p class='xp-message error'>ID do usuário não informado.</p>"; exit; }

try {
    $stmt = $conn->prepare("SELECT id, nome, email FROM usuarios WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) { echo "<p class='xp-message error'>Usuário não encontrado.</p>"; exit; }
} catch (PDOException $e) {
    echo "<p class='xp-message error'>Erro: " . htmlspecialchars($e->getMessage()) . "</p>";
    exit;
}
?>

<h2>Editar Usuário</h2>

<form method="post">
    <input type="hidden" name="id" value="<?= htmlspecialchars($usuario['id']) ?>">

    <div>
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" required>
    </div>

    <div>
        <label for="email">E-mail:</label>
        <input type="email" name="email" id="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>
    </div>

    <div>
        <label for="senha">Nova Senha:</label>
        <input type="password" name="senha" id="senha" placeholder="Deixe vazio para manter">
    </div>

    <button type="submit">Salvar Alterações</button>
</form>

<style>
form {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

form div {
    display: flex;
    justify-content: flex-start;
    align-items: center;
    gap: 8px;
}

form label {
    min-width: 90px;
    text-align: right;
}

input, select, button {
    height: 22px;
    font-size: 12px;
    padding: 0 6px;
    border: 1px solid #888;
    background-color: #ece9d8;
    box-sizing: border-box;
}

button {
    cursor: pointer;
}

button:hover {
    background-color: #d4d0c8;
}

.xp-message.success {
    background: #d9ffd9;
    border: 1px solid #6b6;
    padding: 6px;
    border-radius: 3px;
}

.xp-message.error {
    background: #ffd9d9;
    border: 1px solid #b66;
    padding: 6px;
    border-radius: 3px;
}
</style>
