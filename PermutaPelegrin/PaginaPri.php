<?php
// Certifique-se de que o arquivo de conexão PDO está no mesmo diretório
require 'db_connect.php'; 

// 1. LÓGICA DE INSERÇÃO DE TAREFAS
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['titulo'])) {
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);

    if (!empty($titulo)) {
        try {
            $sql = "INSERT INTO tarefas (titulo, descricao) VALUES (?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$titulo, $descricao]);
            // Redireciona para evitar reenvio do formulário (PRG pattern)
            header("Location: PaginaPri.php");
            exit;
        } catch (\PDOException $e) {
            // Em um ambiente de produção, registre o erro. Aqui, apenas exibimos.
            echo "<div class='alert alert-danger'>Erro ao inserir tarefa: " . $e->getMessage() . "</div>";
        }
    }
}

// 2. LÓGICA DE LISTAGEM DE TAREFAS
// CORREÇÃO CRÍTICA: Inicializa $tarefas como um array vazio
$tarefas = []; 

try {
    $sql_select = "SELECT id, titulo, descricao, concluida FROM tarefas ORDER BY concluida ASC, data_criacao DESC";
    $stmt_select = $pdo->query($sql_select);
    $tarefas = $stmt_select->fetchAll();
} catch (\PDOException $e) {
    // Se a consulta falhar (ex: a tabela 'tarefas' não existe), 
    // $tarefas permanece como um array vazio, evitando o erro Fatal Error.
    // Opcional: Mostre um erro amigável ao usuário
    // echo "<div class='alert alert-danger'>Não foi possível carregar as tarefas. Verifique a conexão com o banco de dados.</div>";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List Simples | PHP/MySQL/Ajax</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .card-header { background-color: #007bff; color: white; }
        .card { border-top: 3px solid #007bff; }
        .todo-item { border-left: 5px solid transparent; }
        .todo-concluida { background-color: #e9ecef; color: #6c757d; text-decoration: line-through; border-left-color: #28a745 !important; }
        .todo-concluida .btn-toggle { background-color: #28a745 !important; border-color: #28a745 !important; }
    </style>
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center mb-4 text-primary">Sistema Simples de Lista de Tarefas</h1>

        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Nova Tarefa</h3>
                    </div>
                    <div class="card-body">
                        <form id="form-nova-tarefa" method="POST" action="PaginaPri.php">
                            <div class="mb-3">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" id="titulo" name="titulo" required>
                            </div>
                            <div class="mb-3">
                                <label for="descricao" class="form-label">Descrição (Opcional)</label>
                                <textarea class="form-control" id="descricao" name="descricao" rows="3"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Cadastrar Tarefa</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Lista de Tarefas Pendentes e Concluídas</h3>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush" id="lista-tarefas">
                            <?php if (count($tarefas) > 0): ?>
                                <?php foreach ($tarefas as $tarefa):
                                    $concluida_class = $tarefa['concluida'] ? 'todo-concluida' : '';
                                    $btn_class = $tarefa['concluida'] ? 'btn-success' : 'btn-outline-secondary';
                                    $btn_text = $tarefa['concluida'] ? 'Concluída' : 'Marcar';
                                ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center todo-item <?= $concluida_class; ?>" data-id="<?= $tarefa['id']; ?>">
                                    <div>
                                        <h5 class="mb-1"><?= htmlspecialchars($tarefa['titulo']); ?></h5>
                                        <small class="text-muted"><?= htmlspecialchars($tarefa['descricao']); ?></small>
                                    </div>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-toggle <?= $btn_class; ?>" data-id="<?= $tarefa['id']; ?>" data-status="<?= $tarefa['concluida'] ? '0' : '1'; ?>">
                                            <?= $btn_text; ?>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger btn-excluir" data-id="<?= $tarefa['id']; ?>">
                                            Excluir
                                        </button>
                                    </div>
                                </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="list-group-item text-center text-muted">
                                    Nenhuma tarefa cadastrada.
                                    <?php if (empty($tarefas) && isset($e)): ?>
                                        <br><small class="text-danger">Atenção: Houve um problema ao carregar os dados. Verifique o `db_connect.php`.</small>
                                    <?php endif; ?>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // 1. Lógica para MARCAR/DESMARCAR TAREFA (AJAX)
            $(document).on('click', '.btn-toggle', function() {
                const button = $(this);
                const taskId = button.data('id');
                const newStatus = button.data('status');
                const listItem = button.closest('.list-group-item');

                $.ajax({
                    url: 'api.php',
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        action: 'toggle_status',
                        id: taskId,
                        status: newStatus
                    }),
                    success: function(response) {
                        if (response.success) {
                            if (newStatus == '1') {
                                listItem.addClass('todo-concluida');
                                button.removeClass('btn-outline-secondary').addClass('btn-success').text('Concluída');
                                button.data('status', '0');
                            } else {
                                listItem.removeClass('todo-concluida');
                                button.removeClass('btn-success').addClass('btn-outline-secondary').text('Marcar');
                                button.data('status', '1');
                            }
                            reorderList();
                        } else {
                            alert('Erro ao atualizar status: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Erro na comunicação com o servidor. Verifique o api.php');
                    }
                });
            });

            // 2. Lógica para EXCLUIR TAREFA (AJAX)
            $(document).on('click', '.btn-excluir', function() {
                if (!confirm('Tem certeza que deseja excluir esta tarefa?')) {
                    return;
                }
                const button = $(this);
                const taskId = button.data('id');
                const listItem = button.closest('.list-group-item');

                $.ajax({
                    url: 'api.php',
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        action: 'delete_task',
                        id: taskId
                    }),
                    success: function(response) {
                        if (response.success) {
                            listItem.fadeOut(300, function() {
                                $(this).remove();
                            });
                        } else {
                            alert('Erro ao excluir tarefa: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Erro na comunicação com o servidor. Verifique o api.php');
                    }
                });
            });
            
            // Função para reordenar a lista (concluídas para o final)
            function reorderList() {
                const $list = $('#lista-tarefas');
                const $items = $list.children('li');

                $items.sort(function(a, b) {
                    const aConcluida = $(a).hasClass('todo-concluida');
                    const bConcluida = $(b).hasClass('todo-concluida');

                    if (aConcluida === bConcluida) return 0;
                    if (aConcluida && !bConcluida) return 1;
                    if (!aConcluida && bConcluida) return -1;
                }).appendTo($list);
            }
        });
    </script>
</body>
</html>