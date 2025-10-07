<?php
// Verifica se veio via POST — se sim, processa o retorno aqui dentro mesmo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include '../config/conn.php'; // aqui o $conn é um objeto PDO
    // Recebe os dados do formulário
    $nome_empresa = $_POST['nome_empresa'] ?? '';
    $cnpj = $_POST['cnpj'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $email = $_POST['email'] ?? '';
    $endereco = $_POST['endereco'] ?? '';

    try {
        $stmt = $conn->prepare("INSERT INTO fornecedores (nome_empresa, cnpj, telefone, email, endereco) VALUES (:nome_empresa, :cnpj, :telefone, :email, :endereco)");
        $stmt->execute([
            ':nome_empresa' => $nome_empresa,
            ':cnpj' => $cnpj,
            ':telefone' => $telefone,
            ':email' => $email,
            ':endereco' => $endereco
        ]);

        echo "<p class='xp-message success'>Fornecedor <strong>$nome_empresa</strong> cadastrado com sucesso!</p>";
    } catch (PDOException $e) {
        echo "<p class='xp-message error'>Erro ao cadastrar fornecedor: " . htmlspecialchars($e->getMessage()) . "</p>";
    }

    exit; // impede renderização do form abaixo
}
?>

<!-- Janela Cadastro Fornecedor -->
<h2>Cadastro de Fornecedor</h2>

<form method="post">
    <div>
        <label for="nome_empresa">Empresa:</label>
        <input type="text" name="nome_empresa" id="nome_empresa" required />
    </div>

    <div>
        <label for="cnpj">CNPJ:</label>
        <input type="text" name="cnpj" id="cnpj" required />
    </div>

    <div>
        <label for="telefone">Telefone:</label>
        <input type="tel" name="telefone" id="telefone" required />
    </div>

    <div>
        <label for="email">E-mail:</label>
        <input type="email" name="email" id="email" required />
    </div>

    <div>
        <label for="endereco">Endereço:</label>
        <input type="text" name="endereco" id="endereco" required />
    </div>

    <button type="submit">Cadastrar</button>
</form>