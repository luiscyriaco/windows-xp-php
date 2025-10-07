<?php
include '../config/conn.php'; // conexão PDO

function getProdutos($conn) {
    try {
        $stmt = $conn->query("
            SELECT p.id, p.nome, p.descricao, p.quantidade, p.preco, f.nome_empresa AS fornecedor_nome
            FROM produtos p
            LEFT JOIN fornecedores f ON p.fornecedor_id = f.id
            ORDER BY p.id DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

$produtos = getProdutos($conn);
?>

<h2>Lista de Produtos</h2>

<div id="produtos-container">
    <?php if (count($produtos) > 0): ?>
        <table class="xp-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Quantidade</th>
                    <th>Preço</th>
                    <th>Fornecedor</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produtos as $produto): ?>
                    <tr data-id="<?= $produto['id'] ?>">
                        <td><?= htmlspecialchars($produto['id']) ?></td>
                        <td><?= htmlspecialchars($produto['nome']) ?></td>
                        <td><?= htmlspecialchars($produto['descricao']) ?></td>
                        <td><?= htmlspecialchars($produto['quantidade']) ?></td>
                        <td><?= htmlspecialchars($produto['preco']) ?></td>
                        <td><?= htmlspecialchars($produto['fornecedor_nome'] ?? '—') ?></td>
                        <td>
                            <button onclick="newWindow('Editar Produto','edit_product.php?id=<?= $produto['id'] ?>')">Editar</button>
                            <button onclick="newWindow('Excluir Produto','delete_product.php?id=<?= $produto['id'] ?>')">Excluir</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="xp-message">Nenhum produto cadastrado ainda.</p>
    <?php endif; ?>
</div>

<script>
function refreshProdutoTable() {
    fetch('show_produtos.php')
        .then(res => res.text())
        .then(html => {
            document.getElementById('produtos-container').innerHTML = html;
        })
        .catch(err => console.error(err));
}
</script>
