<?php
include '../config/conn.php'; // conexão PDO

$id = $_GET['id'] ?? $_POST['id'] ?? '';
if (!$id) { echo "<p class='xp-message error'>ID do produto não informado.</p>"; exit; }

// POST → excluir
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $conn->prepare("DELETE FROM produtos WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo "<p class='xp-message success'>Produto excluído com sucesso!</p>";
            echo "<script>
                if(window.opener && typeof window.opener.refreshProdutoTable==='function'){
                    window.opener.refreshProdutoTable();
                }
                setTimeout(()=>window.close(),800);
            </script>";
        } else {
            echo "<p class='xp-message error'>Nenhum produto encontrado com esse ID.</p>";
        }
    } catch (PDOException $e) {
        echo "<p class='xp-message error'>Erro ao excluir produto: ".htmlspecialchars($e->getMessage())."</p>";
    }
    exit;
}

// GET → confirmação
try {
    $stmt = $conn->prepare("SELECT nome FROM produtos WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $produto = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$produto) { echo "<p class='xp-message error'>Produto não encontrado.</p>"; exit; }
} catch (PDOException $e) {
    echo "<p class='xp-message error'>Erro: ".htmlspecialchars($e->getMessage())."</p>"; exit;
}
?>

<h2>Excluir Produto</h2>
<p>Tem certeza que deseja excluir o produto <strong><?= htmlspecialchars($produto['nome']) ?></strong>?</p>

<form method="post">
    <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
    <button type="submit">Sim, excluir</button>
</form>
