<?php
include '../config/conn.php'; // conexão PDO

function getUsers($conn)
{
    try {
        $stmt = $conn->query("SELECT id, nome, email FROM usuarios ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

$usuarios = getUsers($conn);
?>

<h2>Lista de Usuários</h2>

<div id="users-container">
    <?php if (count($usuarios) > 0): ?>
        <table class="xp-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr data-id="<?= $usuario['id'] ?>">
                        <td><?= htmlspecialchars($usuario['id']) ?></td>
                        <td><?= htmlspecialchars($usuario['nome']) ?></td>
                        <td><?= htmlspecialchars($usuario['email']) ?></td>
                        <td>
                            <button class="xp-btn-edit" onclick="newWindow('Editar Usuário','edit_user','<?= $usuario['id'] ?>')">Editar</button>
                            <button class="xp-btn-delete" onclick="newWindow('Excluir Usuário','delete_user','<?= $usuario['id'] ?>')">Excluir</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="xp-message">Nenhum usuário cadastrado ainda.</p>
    <?php endif; ?>
</div>

<style>
/* === Botões estilo XP === */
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

/* === Mensagens === */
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

/* === Tabela estilo XP === */
.xp-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
    font-size: 14px;
}

.xp-table th,
.xp-table td {
    border: 1px solid #999;
    padding: 6px 8px;
    text-align: left;
}

.xp-table th {
    background-color: #d4d0c8;
    color: #000;
    font-weight: bold;
}

.xp-table tr:nth-child(even) {
    background-color: #f2f2f2;
}
</style>

<script>
function attachUserButtons() {
    document.querySelectorAll('.xp-btn-edit').forEach(btn => {
        btn.onclick = () => {
            const id = btn.closest('tr').dataset.id;
            if (typeof newWindow === 'function') {
                newWindow(`Editar Usuário ${id}`, `app/edit_user.php?id=${id}`);
            } else {
                alert('Função newWindow não encontrada.');
            }
        };
    });

    document.querySelectorAll('.xp-btn-delete').forEach(btn => {
        btn.onclick = () => {
            const id = btn.closest('tr').dataset.id;
            if (typeof newWindow === 'function') {
                newWindow(`Excluir Usuário ${id}`, `app/delete_user.php?id=${id}`);
            } else {
                alert('Função newWindow não encontrada.');
            }
        };
    });
}

document.addEventListener('DOMContentLoaded', attachUserButtons);

function refreshUserTable() {
    fetch('app/show_users.php')
        .then(res => res.text())
        .then(html => {
            document.getElementById('users-container').innerHTML = html;
            attachUserButtons();
        })
        .catch(err => console.error(err));
}
</script>
