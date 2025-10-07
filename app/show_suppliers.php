<?php
include '../config/conn.php'; // conexão PDO

function getSuppliers($conn)
{
    try {
        $stmt = $conn->query("SELECT id, nome_empresa, cnpj, telefone, email, endereco FROM fornecedores ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

$fornecedores = getSuppliers($conn);
?>

<h2>Lista de Fornecedores</h2>

<div id="suppliers-container">
    <?php if (count($fornecedores) > 0): ?>
        <table class="xp-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome da Empresa</th>
                    <th>CNPJ</th>
                    <th>Telefone</th>
                    <th>E-mail</th>
                    <th>Endereço</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($fornecedores as $fornecedor): ?>
                    <tr data-id="<?= $fornecedor['id'] ?>">
                        <td><?= htmlspecialchars($fornecedor['id']) ?></td>
                        <td><?= htmlspecialchars($fornecedor['nome_empresa']) ?></td>
                        <td><?= htmlspecialchars($fornecedor['cnpj']) ?></td>
                        <td><?= htmlspecialchars($fornecedor['telefone']) ?></td>
                        <td><?= htmlspecialchars($fornecedor['email']) ?></td>
                        <td><?= htmlspecialchars($fornecedor['endereco']) ?></td>
                        <td>
                            <button onclick="newWindow('Editar Fornecedor','edit_supplier','<?= $fornecedor['id'] ?>')">Editar</button>
                            <button onclick="newWindow('Excluir Fornecedor','delete_supplier','<?= $fornecedor['id'] ?>')">Excluir</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="xp-message">Nenhum fornecedor cadastrado ainda.</p>
    <?php endif; ?>
</div>

<style>
    .xp-btn-edit,
    .xp-btn-delete {
        background-color: #ece9d8;
        border: 1px solid #888;
        padding: 4px 8px;
        cursor: pointer;
        font-size: 13px;
        margin-right: 4px;
    }

    .xp-btn-edit:hover,
    .xp-btn-delete:hover {
        background-color: #d4d0c8;
    }

    .xp-message {
        margin-top: 6px;
        padding: 6px;
        border-radius: 3px;
    }

    .xp-message.success {
        background: #d9ffd9;
        border: 1px solid #6b6;
    }

    .xp-message.error {
        background: #ffd9d9;
        border: 1px solid #b66;
    }
</style>

<script>
    function attachSupplierButtons() {
        document.querySelectorAll('.xp-btn-edit').forEach(btn => {
            btn.onclick = () => {
                const id = btn.dataset.id;
                if (typeof newWindow === 'function') {
                    newWindow(`Editar Fornecedor ${id}`, `app/edit_supplier.php?id=${id}`);
                } else {
                    alert('Função newWindow não encontrada.');
                }
            };
        });

        document.querySelectorAll('.xp-btn-delete').forEach(btn => {
            btn.onclick = () => {
                const id = btn.dataset.id;
                if (typeof newWindow === 'function') {
                    newWindow(`Excluir Fornecedor ${id}`, `app/delete_supplier.php?id=${id}`);
                } else {
                    alert('Função newWindow não encontrada.');
                }
            };
        });
    }

    // chama a função quando o DOM estiver pronto
    document.addEventListener('DOMContentLoaded', attachSupplierButtons);

    // função para atualizar a tabela via AJAX sem reload
    function refreshSupplierTable() {
        fetch('app/show_suppliers.php')
            .then(res => res.text())
            .then(html => {
                document.getElementById('suppliers-container').innerHTML = html;
                attachSupplierButtons(); // reaplica eventos
            })
            .catch(err => console.error(err));
    }

    // Exemplo de uso:
    // window.refreshSupplierTable(); dentro de edit_supplier.php ou delete_supplier.php
</script>
