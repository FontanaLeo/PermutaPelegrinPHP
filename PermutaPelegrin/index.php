<?php
require 'db_connect.php';

// LÓGICA DE INSERÇÃO DE TAREFAS
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['titulo'])) {
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);

    if (!empty($titulo)) {
        $sql = "INSERT INTO tarefas (titulo, descricao) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$titulo, $descricao]);
        // Redireciona para evitar reenvio do formulário (Post/Redirect/Get pattern)
        header("Location: index.php");
        exit;
    }
}

// LÓGICA DE LISTAGEM DE TAREFAS
try {
    $sql_select = "SELECT id, titulo, descricao, concluida FROM tarefas ORDER BY concluida ASC, data_criacao DESC";
    $stmt_select = $pdo->query($sql_select);
    $tarefas = $stmt_select->fetchAll();
} catch (\PDOException $e) {
    // Se ocorrer um erro no banco (tabela inexistente, etc.), $tarefas será vazio
    $tarefas = [];
}
?>